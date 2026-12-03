#!/usr/bin/env python3
"""
Ekstraktor rincian nilai SKD & SKB untuk formasi PRANATA KOMPUTER AHLI PERTAMA
dari PDF Pengumuman Hasil Integrasi CPNS (mendukung Format A SSCASN Rincian BKN
dan Format B Lampiran Tabel Rekap Pemda/Kementerian secara berbasis koordinat bbox).
"""

import hashlib
import json
import os
import re
import subprocess
import sys
import xml.etree.ElementTree as ET
from typing import Any


TARGET_POSITION = "PRANATA KOMPUTER AHLI PERTAMA"

STATUS_LABELS = {
    "P/L": "Lulus Seleksi CPNS",
    "L": "Lulus Seleksi CPNS",
    "P/L-U1": "Lulus Optimalisasi (Lokasi Sama)",
    "P/L-U3": "Lulus Optimalisasi (Lokasi Berbeda)",
    "P/L-E1": "Lulus Optimalisasi Khusus (Lokasi Berbeda)",
    "P/L-E2": "Lulus Optimalisasi Khusus (Lokasi Sama)",
    "P/L-E3": "Lulus Optimalisasi (Antar Formasi/Lokasi)",
    "U-1": "Lulus Optimalisasi (Lokasi Sama)",
    "U-3": "Lulus Optimalisasi (Lokasi Berbeda)",
    "TL": "Tidak Lulus (Peringkat Formasi)",
    "TH": "Tidak Hadir Tahapan SKB",
    "TMS": "Tidak Memenuhi Syarat",
    "TMS-1": "TMS Nilai / Berkas",
    "APS": "Mengundurkan Diri (APS)",
}

PASSED_CODES = {
    "P/L", "L", "P/L-U1", "P/L-U3", "P/L-E1", "P/L-E2", "P/L-E3",
    "U-1", "U-3", "L-1", "L-2",
}


def parse_num(value: str | None) -> float | None:
    if value is None:
        return None
    cleaned = value.strip().replace(",", ".")
    if not cleaned:
        return None
    try:
        return float(cleaned)
    except ValueError:
        return None


def collapse_ws(text: str | None) -> str:
    if not text:
        return ""
    return re.sub(r"\s+", " ", text).strip()


def status_info(code: str | None) -> tuple[str, str, bool]:
    norm = (code or "").strip().upper()
    label = STATUS_LABELS.get(norm, f"Status: {norm}" if norm else "Tidak Diketahui")
    is_passed = norm in PASSED_CODES or norm.startswith("P/L") or norm.startswith("L-")
    return norm, label, is_passed


def strip_right_count(text: str) -> str:
    return re.sub(r"\s+\d+\s*$", "", text).strip()


def extract_page_words(pdf_path: str, pno: int) -> list[dict[str, Any]]:
    xml_out = subprocess.check_output(
        ["pdftotext", "-bbox", "-f", str(pno), "-l", str(pno), pdf_path, "-"],
        text=True,
        errors="ignore",
    )
    root = ET.fromstring(xml_out)
    ns = {"x": "http://www.w3.org/1999/xhtml"}
    words: list[dict[str, Any]] = []
    for w in root.findall(".//x:word", ns):
        txt = (w.text or "").strip()
        if not txt:
            continue
        words.append({
            "text": txt,
            "x0": float(w.attrib["xMin"]),
            "y0": float(w.attrib["yMin"]),
            "x1": float(w.attrib["xMax"]),
            "y1": float(w.attrib["yMax"]),
        })
    return words


def join_words_ordered(words: list[dict[str, Any]], y_tol: float = 3.0) -> str:
    if not words:
        return ""
    sorted_w = sorted(words, key=lambda w: (round(w["y0"] / y_tol), w["x0"]))
    lines: list[list[dict[str, Any]]] = []
    for w in sorted_w:
        if not lines or abs(w["y0"] - lines[-1][0]["y0"]) > y_tol:
            lines.append([w])
        else:
            lines[-1].append(w)
    joined_lines = [" ".join(item["text"] for item in sorted(line, key=lambda x: x["x0"])) for line in lines]
    return collapse_ws(" ".join(joined_lines))


def parse_format_a_sscasn(pdf_path: str, pages: list[str], source_file: str, source_hash: str) -> list[dict[str, Any]]:
    """Format A: Lampiran SSCASN BKN ('HASIL INTEGRASI SKD DAN SKB (RINCIAN)')."""
    rows: list[dict[str, Any]] = []
    ctx: dict[str, str | None] = {
        "instansi": None,
        "jabatan": None,
        "lokasi": None,
        "jenis": None,
    }

    r_pes = re.compile(r"\b(2[0-9]\d{12,20})\b")
    for pno, page in enumerate(pages, 1):
        has_header = "HASIL INTEGRASI SKD DAN SKB" in page
        is_rekap = "REKAP HASIL INTEGRASI" in page

        if has_header:
            m_inst = re.search(r"^\s*Instansi\s*:\s*\S*\s*-\s*(.+)$", page, re.M)
            m_jab = re.search(r"^\s*Jabatan(?:\s+Formasi)?\s*:\s*\S+\s*-\s*(.+)$", page, re.M)
            m_jen = re.search(r"^\s*Jenis Formasi\s*:\s*\S+\s*-\s*(.+)$", page, re.M)
            if m_inst:
                ctx["instansi"] = strip_right_count(m_inst.group(1))
            if m_jab:
                ctx["jabatan"] = strip_right_count(m_jab.group(1))
            if m_jen:
                ctx["jenis"] = strip_right_count(m_jen.group(1))

            if is_rekap:
                continue

        if (ctx["jabatan"] or "").upper() != TARGET_POSITION:
            continue

        # Hanya panggil pdftotext -bbox untuk halaman detail Prakom Ahli Pertama yang punya nomor peserta
        participant_matches = list(r_pes.finditer(page))
        if not participant_matches:
            continue

        words = extract_page_words(pdf_path, pno)

        # Jika header ada di halaman ini, ekstrak Lokasi Formasi presisi via bbox (abaikan angka Jumlah di x0 >= 530)
        if has_header:
            jab_y = next((w["y0"] for w in words if w["x0"] < 90 and w["text"] == "Jabatan"), None)
            jen_y = next((w["y0"] for w in words if w["x0"] < 90 and w["text"] == "Jenis"), None)
            pend_y = next((w["y0"] for w in words if w["x0"] < 90 and w["text"] == "Pendidikan"), None)
            lok_y = next((w["y0"] for w in words if w["x0"] < 90 and w["text"] == "Lokasi"), None)
            if lok_y is not None:
                y_start = (jab_y + 4.0) if jab_y is not None else (lok_y - 18.0)
                y_end = (jen_y - 2.0) if jen_y is not None else ((pend_y - 2.0) if pend_y is not None else (lok_y + 20.0))
                # Cari posisi '-' setelah kode lokasi
                dash_x = next(
                    (w["x1"] for w in words if abs(w["y0"] - lok_y) <= 4.0 and 120 <= w["x0"] <= 230 and w["text"] == "-"),
                    185.0,
                )
                lok_words = [
                    w for w in words
                    if y_start <= w["y0"] <= y_end and (dash_x + 2.0) <= w["x0"] < 530.0
                ]
                lok_str = join_words_ordered(lok_words)
                if lok_str:
                    ctx["lokasi"] = lok_str

        # Ekstrak tiap blok peserta berdasarkan posisi y dari word nomor peserta '24...'
        p_words = sorted(
            [w for w in words if r_pes.fullmatch(w["text"])],
            key=lambda w: w["y0"],
        )

        # Gunakan juga pemotongan blok teks dari pdftotext -layout untuk angka sub-nilai SKD & SKB
        lines = page.splitlines()
        layout_blocks: dict[str, str] = {}
        li = 0
        while li < len(lines):
            mp = r_pes.search(lines[li])
            if mp:
                np = mp.group(1)
                lj = li + 1
                buf = []
                while lj < len(lines):
                    if r_pes.search(lines[lj]) or "Laporan digenerate" in lines[lj]:
                        break
                    buf.append(lines[lj])
                    lj += 1
                layout_blocks[np] = "\n".join(buf)
                li = lj
            else:
                li += 1

        for idx, pw in enumerate(p_words):
            no_peserta = pw["text"]
            py = pw["y0"]

            # Cari baris "Informasi Hasil Integrasi Nilai" di bawah baris No Peserta sebagai batas bawah nama/pendidikan
            info_y = next(
                (w["y0"] for w in words if w["text"] == "Informasi" and py < w["y0"] < py + 45.0),
                py + 18.0,
            )
            header_y = max(
                [w["y0"] for w in words if w["text"] == "Pendidikan" and py - 45.0 < w["y0"] < py],
                default=py - 18.0,
            )

            # Pendidikan: x in [130 .. 223], Nama: x in [223 .. 405], IPK: x >= 530 sekitar py
            pend_words = [
                w for w in words
                if (header_y + 6.0) <= w["y0"] < (info_y - 2.0) and 130.0 <= w["x0"] < 223.0
            ]
            nama_words = [
                w for w in words
                if (header_y + 6.0) <= w["y0"] < (info_y - 2.0) and 223.0 <= w["x0"] < 405.0
            ]
            ipk_words = [
                w for w in words
                if (py - 8.0) <= w["y0"] <= (py + 8.0) and w["x0"] >= 530.0 and re.fullmatch(r"\d+\.\d+", w["text"])
            ]

            pendidikan = join_words_ordered(pend_words)
            nama = join_words_ordered(nama_words)
            ipk = float(ipk_words[0]["text"]) if ipk_words else None

            block_txt = layout_blocks.get(no_peserta, "")
            twk = tiu = tkp = skd_tot = None
            skd_100 = skd_40 = skb_tot = skb_60 = final_score = None
            ket = None
            skb_parts: list[dict[str, Any]] = []

            m_twk = re.search(r"1\.\s+Tes Wawasan Kebangsaan \(TWK\)\s+(\d+)", block_txt)
            m_tiu = re.search(r"2\.\s+Tes Intelegensi Umum \(TIU\)\s+(\d+)\s+(\d+)\s+([\d.,]+)\s+([\d.,]+)", block_txt)
            m_tkp = re.search(r"3\.\s+Tes Karakteristik Pribadi \(TKP\)\s+(\d+)", block_txt)
            if m_twk:
                twk = int(m_twk.group(1))
            if m_tiu:
                tiu = int(m_tiu.group(1))
                skd_tot = int(m_tiu.group(2))
                skd_100 = parse_num(m_tiu.group(3))
                skd_40 = parse_num(m_tiu.group(4))
            if m_tkp:
                tkp = int(m_tkp.group(1))

            m_fin = re.search(r"Bobot\s+60%\s+([\d.,]+)\s+([A-Z0-9/\-]+)", block_txt)
            if m_fin:
                final_score = parse_num(m_fin.group(1))
                ket = m_fin.group(2).strip()
            else:
                m_fin2 = re.search(r"\(2\)\s*X\s*\(3\).*?\n\s*([\d.,]+)\s+([A-Z0-9/\-]+)\s*$", block_txt, re.M)
                if m_fin2:
                    final_score = parse_num(m_fin2.group(1))
                    ket = m_fin2.group(2).strip()

            skb_section = block_txt.split("Seleksi Kompetensi Bidang")[-1] if "Seleksi Kompetensi Bidang" in block_txt else ""
            for m_sub in re.finditer(
                r"^\s*(\d+\s*-\s*[A-Za-z0-9/ ]+?)\s{2,}([\d.,]+)\s+([\d.,]+)\s+(\d+\s*%)\s+([\d.,]+)\s*$",
                skb_section,
                re.M,
            ):
                skb_parts.append({
                    "method": collapse_ws(m_sub.group(1)),
                    "raw": parse_num(m_sub.group(2)),
                    "scale_100": parse_num(m_sub.group(3)),
                    "weight": m_sub.group(4).replace(" ", ""),
                    "weighted": parse_num(m_sub.group(5)),
                })

            for sline in skb_section.splitlines():
                if re.search(r"^\s*\d+\s*-\s*", sline) or "Bobot" in sline or "(1)" in sline or "(2)" in sline:
                    continue
                nums = re.findall(r"(?<![\d.])\d+[.,]\d+(?![\d.])", sline)
                if len(nums) == 2 and parse_num(nums[0]) != final_score:
                    skb_tot = parse_num(nums[0])
                    skb_60 = parse_num(nums[1])

            norm_code, status_lbl, passed = status_info(ket)
            rows.append({
                "source_file": source_file,
                "source_hash": source_hash,
                "year": int("20" + no_peserta[:2]),
                "institution": ctx["instansi"] or "Instansi CPNS",
                "formation_name": TARGET_POSITION,
                "location": ctx["lokasi"] or "-",
                "formation_type": (ctx["jenis"] or "UMUM").upper(),
                "participant_no": no_peserta,
                "participant_name": nama,
                "education": pendidikan or None,
                "gpa": ipk,
                "twk": twk,
                "tiu": tiu,
                "tkp": tkp,
                "skd_total": skd_tot,
                "skd_scale_100": skd_100,
                "skd_weighted": skd_40,
                "skb_total": skb_tot,
                "skb_weighted": skb_60,
                "skb_breakdown": skb_parts,
                "final_score": final_score,
                "status_code": norm_code,
                "status_label": status_lbl,
                "is_passed": passed,
            })

    return rows


def detect_pemda_institution(pages: list[str], fallback_name: str) -> str:
    head = "\n".join(pages[:2])
    m = re.search(r"DI LINGKUNGAN\s+(.+?)\s+(?:TAHUN|T\.A\.|TA\b)", head, re.I)
    if m:
        return collapse_ws(m.group(1)).title()
    m2 = re.search(r"(PEMERINTAH\s+(?:PROVINSI|KABUPATEN|KOTA)\s+[A-Z ]+|KEMENTERIAN\s+[A-Z ]+|BADAN\s+[A-Z ]+)", head)
    if m2:
        return collapse_ws(m2.group(1)).title()
    return fallback_name


def parse_format_b_tabular(pdf_path: str, pages: list[str], source_file: str, source_hash: str) -> list[dict[str, Any]]:
    """Format B: Lampiran tabel rekap 1 baris per peserta (berbasis koordinat bbox kolom)."""
    rows: list[dict[str, Any]] = []
    default_inst = detect_pemda_institution(pages, os.path.splitext(source_file)[0])

    r_pes = re.compile(r"\b(2[0-9]\d{12,20})\b")
    for pno, page in enumerate(pages, 1):
        if TARGET_POSITION not in page.upper():
            continue

        words = extract_page_words(pdf_path, pno)

        # Deteksi batas x tiap kolom dari posisi kata-kata baris peserta + header tabel
        p_words = sorted(
            [w for w in words if r_pes.fullmatch(w["text"])],
            key=lambda w: w["y0"],
        )
        if not p_words:
            continue

        # Cari batas awal kolom Jabatan & Jenis Formasi & Nilai numerik di halaman ini
        # Header tabel berisi: No. Peserta | Nama | Lokasi Formasi | Jenis Formasi | Jabatan | TWK ...
        jab_header = next((w for w in words if w["text"] == "Jabatan" and w["y0"] < p_words[0]["y0"]), None)
        jenis_header = next((w for w in words if w["text"] == "Jenis" and w["y0"] < p_words[0]["y0"]), None)
        twk_word = next((w for w in words if w["text"] == "TWK" and w["y0"] < p_words[0]["y0"]), None)

        # Di tiap baris yang memuat PRANATA KOMPUTER AHLI PERTAMA, kumpulkan band y peserta
        all_row_ys = [pw["y0"] for pw in p_words]

        # Kelompokkan kata menjadi band untuk setiap peserta berdasarkan kedekatan y ke row y
        def find_nearest_row_idx(wy: float) -> int | None:
            best_idx = None
            best_dist = 999.0
            for ri, ry in enumerate(all_row_ys):
                dist = abs(wy - ry)
                # Batas setengah jarak ke tetangga row (~5.45 pt pada tinggi baris 10.9 pt, max 6.5 pt)
                prev_half = (ry - all_row_ys[ri - 1]) / 2.0 if ri > 0 else 6.5
                next_half = (all_row_ys[ri + 1] - ry) / 2.0 if ri + 1 < len(all_row_ys) else 6.5
                if -prev_half - 0.5 <= (wy - ry) <= next_half + 0.5 and dist < best_dist:
                    best_dist = dist
                    best_idx = ri
            return best_idx if best_dist <= 8.0 else None

        # Deteksi xMin tempat Lokasi Formasi dimulai (kata pertama 'Pemerintah' atau batas kanan kolom Nama)
        lok_start_x = min(
            [w["x0"] for w in words if w["text"] in {"Pemerintah", "Kementerian", "Badan", "Lembaga", "Komisi", "Mahkamah", "Kejaksaan"} and w["y0"] >= p_words[0]["y0"] - 4],
            default=178.0,
        ) - 1.5
        nama_start_x = p_words[0]["x1"] + 3.0
        jenis_min_bound = (jenis_header["x0"] - 35.0) if jenis_header else (lok_start_x + 250.0)
        jenis_start_x = (jenis_header["x0"] - 15.0) if jenis_header else 465.0
        jab_start_x = (jab_header["x0"] - 50.0) if jab_header else 498.0
        num_start_x = (twk_word["x0"] - 8.0) if twk_word else 600.0

        # Perbaiki batas jenis_start_x hanya di kolom Jenis Formasi (w["x0"] >= jenis_min_bound, huruf kapital penuh)
        jenis_xs = [
            w["x0"] for w in words
            if w["y0"] >= p_words[0]["y0"] - 5
            and w["x0"] >= jenis_min_bound
            and w["x0"] < num_start_x
            and w["text"] in {"UMUM", "LULUSAN", "DISABILITAS", "CUMLAUDE"}
        ]
        if jenis_xs:
            jenis_start_x = min(jenis_xs) - 5.0

        jab_xs = [
            w["x0"] for w in words
            if w["y0"] >= p_words[0]["y0"] - 5 and w["x0"] > jenis_start_x + 5 and w["x0"] < num_start_x and w["text"].upper() == "PRANATA"
        ]
        if jab_xs:
            jab_start_x = min(jab_xs) - 2.0

        grouped: dict[int, list[dict[str, Any]]] = {ri: [] for ri in range(len(p_words))}
        min_table_y = p_words[0]["y0"] - 7.0
        for w in words:
            if w["y0"] < min_table_y:
                continue
            ri = find_nearest_row_idx(w["y0"])
            if ri is not None:
                grouped[ri].append(w)

        for ri, pw in enumerate(p_words):
            row_words = grouped[ri]
            jab_str = join_words_ordered([w for w in row_words if jab_start_x <= w["x0"] < num_start_x])
            if TARGET_POSITION not in jab_str.upper():
                continue

            no_peserta = pw["text"]
            nama = join_words_ordered([w for w in row_words if nama_start_x <= w["x0"] < lok_start_x])
            lokasi = join_words_ordered([w for w in row_words if lok_start_x <= w["x0"] < jenis_start_x])
            jenis = join_words_ordered([w for w in row_words if jenis_start_x <= w["x0"] < jab_start_x]).upper() or "UMUM"

            # Nilai numerik + keterangan berurutan dari kiri ke kanan di x >= num_start_x
            score_words = sorted([w for w in row_words if w["x0"] >= num_start_x], key=lambda w: w["x0"])
            score_tokens = [w["text"] for w in score_words]
            if len(score_tokens) < 10:
                continue

            twk = int(float(score_tokens[0]))
            tiu = int(float(score_tokens[1]))
            tkp = int(float(score_tokens[2]))
            skd_tot = int(float(score_tokens[3]))
            skd_100 = parse_num(score_tokens[4])
            skd_40 = parse_num(score_tokens[5])
            skb_100 = parse_num(score_tokens[6])
            skb_60 = parse_num(score_tokens[7])
            final_score = parse_num(score_tokens[8])
            ket = score_tokens[9]

            instansi = default_inst
            if "|" in lokasi:
                inst_prefix = lokasi.split("|", 1)[0].strip()
                if len(inst_prefix) >= 5:
                    instansi = inst_prefix

            norm_code, status_lbl, passed = status_info(ket)
            rows.append({
                "source_file": source_file,
                "source_hash": source_hash,
                "year": int("20" + no_peserta[:2]),
                "institution": instansi,
                "formation_name": TARGET_POSITION,
                "location": lokasi or "-",
                "formation_type": jenis,
                "participant_no": no_peserta,
                "participant_name": nama,
                "education": None,
                "gpa": None,
                "twk": twk,
                "tiu": tiu,
                "tkp": tkp,
                "skd_total": skd_tot,
                "skd_scale_100": skd_100,
                "skd_weighted": skd_40,
                "skb_total": skb_100,
                "skb_weighted": skb_60,
                "skb_breakdown": [
                    {
                        "method": "SKB Total",
                        "raw": skb_100,
                        "scale_100": skb_100,
                        "weight": "100%",
                        "weighted": skb_60,
                    }
                ],
                "final_score": final_score,
                "status_code": norm_code,
                "status_label": status_lbl,
                "is_passed": passed,
            })

    return rows


def parse_pdf(pdf_path: str) -> list[dict[str, Any]]:
    source_file = os.path.basename(pdf_path)
    with open(pdf_path, "rb") as f:
        source_hash = hashlib.sha256(f.read()).hexdigest()

    txt = subprocess.check_output(["pdftotext", "-layout", pdf_path, "-"], text=True, errors="ignore")
    pages = txt.split("\x0c")

    if any("Informasi Hasil Integrasi Nilai" in p for p in pages):
        return parse_format_a_sscasn(pdf_path, pages, source_file, source_hash)

    return parse_format_b_tabular(pdf_path, pages, source_file, source_hash)


def main() -> int:
    targets = sys.argv[1:]
    if not targets:
        print(json.dumps({"error": "Provide at least one PDF file or directory."}))
        return 1

    pdf_files: list[str] = []
    for target in targets:
        if os.path.isdir(target):
            for entry in sorted(os.listdir(target)):
                if entry.lower().endswith(".pdf"):
                    pdf_files.append(os.path.join(target, entry))
        elif os.path.isfile(target) and target.lower().endswith(".pdf"):
            pdf_files.append(target)

    all_rows: list[dict[str, Any]] = []
    files_meta: list[dict[str, Any]] = []
    for pdf_path in pdf_files:
        extracted = parse_pdf(pdf_path)
        all_rows.extend(extracted)
        files_meta.append({
            "file": os.path.basename(pdf_path),
            "count": len(extracted),
        })

    print(json.dumps({
        "files": files_meta,
        "total": len(all_rows),
        "rows": all_rows,
    }, ensure_ascii=False))
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
