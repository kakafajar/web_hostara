import './bootstrap';
import Alpine from 'alpinejs';
import {
    AlertCircle,
    ArrowRight,
    Check,
    DatabaseBackup,
    Globe,
    HardDrive,
    Info,
    LifeBuoy,
    Loader2,
    Mail,
    Menu,
    Minus,
    Plus,
    Search,
    Server,
    ShieldCheck,
    SlidersHorizontal,
    X,
    createIcons,
} from 'lucide';

const lucideIcons = {
    AlertCircle,
    ArrowRight,
    Check,
    DatabaseBackup,
    Globe,
    HardDrive,
    Info,
    LifeBuoy,
    Loader2,
    Mail,
    Menu,
    Minus,
    Plus,
    Search,
    Server,
    ShieldCheck,
    SlidersHorizontal,
    X,
};

function renderLucideIcons() {
    createIcons({
        icons: lucideIcons,
        attrs: {
            'stroke-width': '1.85',
            'aria-hidden': 'true',
        },
    });
}

function initScrollReveal() {
    const prefersMotion = window.matchMedia?.('(prefers-reduced-motion: no-preference)')?.matches ?? false;
    if (!prefersMotion || !('IntersectionObserver' in window)) {
        return;
    }

    // Assign stagger delays to sibling cards inside .reveal-stagger containers
    document.querySelectorAll('.reveal-stagger').forEach((container) => {
        const children = container.querySelectorAll(':scope > .reveal-on-scroll');
        children.forEach((child, idx) => {
            const delay = Math.min(idx * 110, 440);
            child.style.setProperty('--reveal-delay', `${delay}ms`);
        });
    });

    const targets = document.querySelectorAll('.reveal-on-scroll');
    if (targets.length === 0) return;

    const observer = new IntersectionObserver(
        (entries) => {
            for (const entry of entries) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                } else {
                    entry.target.classList.remove('is-visible');
                }
            }
        },
        { threshold: 0.08, rootMargin: '0px 0px -20px 0px' }
    );

    targets.forEach((el) => {
        el.classList.add('reveal-ready');
        observer.observe(el);
    });
}

document.addEventListener('alpine:init', () => {
    Alpine.data('hostaraApp', (config) => ({
        billingCycle: config.defaultCycle || 'monthly',
        selectedPlanSlug: config.defaultPlanSlug || 'business',
        plans: config.plans || {},
        whmcsEnabled: Boolean(config.whmcsEnabled),
        checkoutBaseUrl: config.checkoutBaseUrl || '',
        leadSubmissionEnabled: Boolean(config.leadSubmissionEnabled),

        mobileMenuOpen: false,
        legalModalOpen: false,
        legalModalTitle: '',
        legalModalContent: '',

        // Domain search state
        domainName: '',
        domainExtension: config.defaultExtension || '.id',
        domainStatus: 'idle', // idle | loading | available | unavailable | not_configured | error
        domainMessage: '',
        domainCheckedFull: '',

        // Order interest form state
        leadForm: {
            name: '',
            email: '',
            domain: '',
            consent: false,
        },
        leadStatus: 'idle', // idle | loading | success | error
        leadMessage: '',
        leadErrors: {},

        get currentPlan() {
            return this.plans[this.selectedPlanSlug] || Object.values(this.plans)[0] || null;
        },

        get currentMonthlyEquivalent() {
            if (!this.currentPlan) return 0;
            return this.currentPlan.monthly_price;
        },

        get currentTotalAmount() {
            if (!this.currentPlan) return 0;
            return this.billingCycle === 'yearly'
                ? this.currentPlan.yearly_price
                : this.currentPlan.monthly_price;
        },

        formatIdr(amount) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
                maximumFractionDigits: 0,
            }).format(amount);
        },

        setBillingCycle(cycle) {
            if (cycle === 'monthly' || cycle === 'yearly') {
                this.billingCycle = cycle;
            }
        },

        selectPlan(slug, scrollToOrder = true) {
            if (!this.plans[slug]) return;
            this.selectedPlanSlug = slug;

            if (this.whmcsEnabled && this.checkoutBaseUrl) {
                const url = new URL(this.checkoutBaseUrl, window.location.origin);
                url.searchParams.set('plan', slug);
                url.searchParams.set('cycle', this.billingCycle);
                window.location.href = url.toString();
                return;
            }

            if (scrollToOrder) {
                const target = document.getElementById('pesan');
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        },

        toggleMobileMenu() {
            this.mobileMenuOpen = !this.mobileMenuOpen;
        },

        closeMobileMenu() {
            this.mobileMenuOpen = false;
        },

        openLegalModal(title, content) {
            this.legalModalTitle = title;
            this.legalModalContent = content;
            this.legalModalOpen = true;
        },

        closeLegalModal() {
            this.legalModalOpen = false;
        },

        async checkDomain() {
            const cleaned = this.domainName.trim().toLowerCase();
            if (!cleaned) {
                this.domainStatus = 'error';
                this.domainMessage = 'Masukkan nama domain terlebih dahulu (contoh: usahaku).';
                return;
            }

            if (!/^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?$/.test(cleaned)) {
                this.domainStatus = 'error';
                this.domainMessage = 'Nama domain hanya boleh berisi huruf, angka, dan tanda hubung (-).';
                return;
            }

            this.domainStatus = 'loading';
            this.domainMessage = 'Memeriksa status layanan domain...';
            this.domainCheckedFull = `${cleaned}${this.domainExtension}`;

            try {
                const params = new URLSearchParams({
                    name: cleaned,
                    extension: this.domainExtension,
                });

                const response = await fetch(`/domain/check?${params.toString()}`, {
                    headers: {
                        Accept: 'application/json',
                    },
                });

                const data = await response.json();

                if (!response.ok) {
                    this.domainStatus = 'error';
                    this.domainMessage = data.message || 'Terjadi kendala saat memeriksa domain.';
                    return;
                }

                this.domainStatus = data.status || 'not_configured';
                this.domainMessage = data.message || 'Layanan pengecekan domain belum terhubung ke registrar.';
            } catch {
                this.domainStatus = 'error';
                this.domainMessage = 'Tidak dapat terhubung ke server. Silakan coba beberapa saat lagi.';
            }
        },

        useCheckedDomainInOrder() {
            if (this.domainCheckedFull) {
                this.leadForm.domain = this.domainCheckedFull;
            }
            const target = document.getElementById('pesan');
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        },

        async submitLead() {
            if (this.leadStatus === 'loading') return;

            this.leadErrors = {};
            this.leadMessage = '';

            if (!this.leadForm.name.trim()) {
                this.leadErrors.name = 'Nama lengkap wajib diisi.';
            }
            if (!this.leadForm.email.trim()) {
                this.leadErrors.email = 'Alamat email wajib diisi.';
            }
            if (!this.leadForm.consent) {
                this.leadErrors.consent = 'Anda perlu menyetujui kebijakan privasi untuk mengirim minat.';
            }

            if (Object.keys(this.leadErrors).length > 0) {
                this.leadStatus = 'error';
                this.leadMessage = 'Periksa kembali kolom yang ditandai.';
                return;
            }

            this.leadStatus = 'loading';

            const csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute('content');

            try {
                const response = await fetch('/leads', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken || '',
                    },
                    body: JSON.stringify({
                        name: this.leadForm.name.trim(),
                        email: this.leadForm.email.trim(),
                        domain: this.leadForm.domain.trim() || null,
                        plan_slug: this.selectedPlanSlug,
                        billing_cycle: this.billingCycle,
                        consent: this.leadForm.consent,
                    }),
                });

                const data = await response.json();

                if (response.status === 422 && data.errors) {
                    const mapped = {};
                    Object.entries(data.errors).forEach(([key, messages]) => {
                        mapped[key] = Array.isArray(messages) ? messages[0] : messages;
                    });
                    this.leadErrors = mapped;
                    this.leadStatus = 'error';
                    this.leadMessage = data.message || 'Data yang Anda masukkan belum valid.';
                    return;
                }

                if (response.status === 429) {
                    this.leadStatus = 'error';
                    this.leadMessage = 'Terlalu banyak percobaan pengiriman. Silakan tunggu sebentar sebelum mencoba lagi.';
                    return;
                }

                if (!response.ok || data.saved === false) {
                    this.leadStatus = 'error';
                    this.leadMessage = data.message || 'Pengiriman minat belum dapat disimpan saat ini.';
                    return;
                }

                this.leadStatus = 'success';
                this.leadMessage = data.message;
                this.leadForm.name = '';
                this.leadForm.email = '';
                this.leadForm.domain = '';
                this.leadForm.consent = false;
            } catch {
                this.leadStatus = 'error';
                this.leadMessage = 'Gagal mengirim permintaan ke server. Periksa koneksi Anda.';
            }
        },
    }));
});

window.Alpine = Alpine;
Alpine.start();

function onReady() {
    renderLucideIcons();
    initScrollReveal();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', onReady);
} else {
    onReady();
}
