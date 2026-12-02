import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import * as pdfjsLib from 'pdfjs-dist';
import pdfWorker from 'pdfjs-dist/build/pdf.worker.min.mjs?url';

pdfjsLib.GlobalWorkerOptions.workerSrc = pdfWorker;

window.Alpine = Alpine;
window.Chart = Chart;
window.pdfjsLib = pdfjsLib;

window.createPdfViewer = (config) => ({
    pdfDoc: null,
    pageNum: config.initialPage || 1,
    totalPages: 0,
    scale: 1.0,
    loading: true,
    error: '',
    saveMsg: '',
    rendering: false,
    pendingPage: null,

    async init() {
        if (!config.url) {
            this.loading = false;
            return;
        }

        try {
            const loadingTask = pdfjsLib.getDocument({
                url: config.url,
                withCredentials: true,
            });
            this.pdfDoc = await loadingTask.promise;
            this.totalPages = this.pdfDoc.numPages;
            if (this.pageNum > this.totalPages) {
                this.pageNum = 1;
            }
            this.loading = false;
            await this.renderPage(this.pageNum);
        } catch (err) {
            this.loading = false;
            this.error = 'Gagal memuat PDF di viewer. Gunakan tombol Tab Baru atau Unduh di atas.';
            console.error(err);
        }
    },

    async renderPage(num) {
        if (!this.pdfDoc) return;
        if (this.rendering) {
            this.pendingPage = num;
            return;
        }
        this.rendering = true;

        try {
            const page = await this.pdfDoc.getPage(num);
            const canvas = this.$refs.pdfCanvas;
            const container = this.$refs.pdfContainer;
            if (!canvas || !container) {
                this.rendering = false;
                return;
            }

            const unscaledViewport = page.getViewport({ scale: 1 });
            const containerWidth = Math.max(container.clientWidth - 24, 280);
            const fitScale = (containerWidth / unscaledViewport.width) * this.scale;
            const outputScale = window.devicePixelRatio || 1;
            const viewport = page.getViewport({ scale: fitScale });

            const ctx = canvas.getContext('2d');
            canvas.width = Math.floor(viewport.width * outputScale);
            canvas.height = Math.floor(viewport.height * outputScale);
            canvas.style.width = `${Math.floor(viewport.width)}px`;
            canvas.style.height = `${Math.floor(viewport.height)}px`;

            const transform = outputScale !== 1 ? [outputScale, 0, 0, outputScale, 0, 0] : null;
            await page.render({ canvasContext: ctx, transform, viewport }).promise;
        } finally {
            this.rendering = false;
            if (this.pendingPage !== null) {
                const next = this.pendingPage;
                this.pendingPage = null;
                this.renderPage(next);
            }
        }
    },

    async goToPage(num) {
        if (!this.pdfDoc) return;
        const target = Math.min(Math.max(parseInt(num, 10) || 1, 1), this.totalPages);
        this.pageNum = target;
        await this.renderPage(target);
        this.saveBookmark();
    },

    prevPage() {
        if (this.pageNum > 1) {
            this.goToPage(this.pageNum - 1);
        }
    },

    nextPage() {
        if (this.pageNum < this.totalPages) {
            this.goToPage(this.pageNum + 1);
        }
    },

    zoomIn() {
        this.scale = Math.min(2.2, Number((this.scale + 0.2).toFixed(1)));
        this.renderPage(this.pageNum);
    },

    zoomOut() {
        this.scale = Math.max(0.6, Number((this.scale - 0.2).toFixed(1)));
        this.renderPage(this.pageNum);
    },

    async saveBookmark() {
        if (!config.saveUrl) return;
        try {
            const res = await fetch(config.saveUrl, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                },
                body: JSON.stringify({ last_page: this.pageNum }),
            });
            if (res.ok) {
                this.saveMsg = `Hal. ${this.pageNum} tersimpan`;
                setTimeout(() => { this.saveMsg = ''; }, 2000);
            }
        } catch (e) {
            console.error(e);
        }
    },
});

// Global keyboard shortcut (Ctrl+K / Cmd+K) for search focus
document.addEventListener('keydown', (event) => {
    if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
        const searchInput = document.getElementById('global-search-input');
        if (searchInput) {
            event.preventDefault();
            searchInput.focus();
            searchInput.select();
        }
    }
});

Alpine.start();
