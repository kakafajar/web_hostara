import './bootstrap';
import Alpine from 'alpinejs';
import {
    AlertCircle,
    ArrowLeft,
    ArrowRight,
    Check,
    ChevronDown,
    DatabaseBackup,
    ExternalLink,
    Eye,
    EyeOff,
    Globe,
    HardDrive,
    Info,
    LayoutDashboard,
    LifeBuoy,
    Loader2,
    LogOut,
    Mail,
    Menu,
    Minus,
    Package,
    Pencil,
    Plus,
    RefreshCw,
    Search,
    Server,
    ShieldCheck,
    ShoppingCart,
    SlidersHorizontal,
    Users,
    Wrench,
    X,
    createIcons,
} from 'lucide';

const lucideIcons = {
    AlertCircle,
    ArrowLeft,
    ArrowRight,
    Check,
    ChevronDown,
    DatabaseBackup,
    ExternalLink,
    Eye,
    EyeOff,
    Globe,
    HardDrive,
    Info,
    LayoutDashboard,
    LifeBuoy,
    Loader2,
    LogOut,
    Mail,
    Menu,
    Minus,
    Plus,
    Package,
    Pencil,
    RefreshCw,
    Search,
    Server,
    ShieldCheck,
    ShoppingCart,
    SlidersHorizontal,
    Users,
    Wrench,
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

function initHeroCursorMotion() {
    const prefersMotion = window.matchMedia?.('(prefers-reduced-motion: no-preference)')?.matches ?? false;
    const finePointer = window.matchMedia?.('(pointer: fine)')?.matches ?? false;
    if (!prefersMotion || !finePointer) {
        return;
    }

    const stages = document.querySelectorAll('.hero-interactive-stage');
    if (stages.length === 0) return;

    stages.forEach((stage) => {
        let rafId = null;
        let targetX = 0;
        let targetY = 0;

        const applyVars = () => {
            stage.style.setProperty('--mx', targetX.toFixed(3));
            stage.style.setProperty('--my', targetY.toFixed(3));
            rafId = null;
        };

        stage.addEventListener('pointermove', (event) => {
            const rect = stage.getBoundingClientRect();
            if (!rect.width || !rect.height) return;

            targetX = ((event.clientX - rect.left) / rect.width - 0.5) * 2;
            targetY = ((event.clientY - rect.top) / rect.height - 0.5) * 2;

            if (!rafId) {
                rafId = window.requestAnimationFrame(applyVars);
            }
        });

        stage.addEventListener('pointerleave', () => {
            targetX = 0;
            targetY = 0;
            if (!rafId) {
                rafId = window.requestAnimationFrame(applyVars);
            }
        });
    });
}

document.addEventListener('alpine:init', () => {
    Alpine.data('hostaraAuthPage', (config) => ({
        mode: config.mode === 'register' ? 'register' : 'login',
        redirectUrl: config.redirectUrl || '/',
        showLoginPassword: false,
        showRegisterPassword: false,
        loginForm: {
            email: '',
            password: '',
            remember: false,
        },
        registerForm: {
            name: '',
            email: '',
            password: '',
            password_confirmation: '',
        },
        otpForm: {
            email: '',
            code: '',
        },
        otpCooldown: 0,
        otpTimerId: null,
        authStatus: 'idle',
        authMessage: '',
        authErrors: {},

        switchMode(nextMode) {
            this.mode = nextMode;
            this.authStatus = 'idle';
            this.authMessage = '';
            this.authErrors = {};
        },

        startOtpCooldown(seconds = 60) {
            if (this.otpTimerId) {
                clearInterval(this.otpTimerId);
                this.otpTimerId = null;
            }
            this.otpCooldown = Math.max(0, Number(seconds) || 0);
            if (this.otpCooldown === 0) return;

            this.otpTimerId = setInterval(() => {
                if (this.otpCooldown > 0) {
                    this.otpCooldown -= 1;
                } else {
                    clearInterval(this.otpTimerId);
                    this.otpTimerId = null;
                }
            }, 1000);
        },

        enterOtpStep(email, message, cooldown = 60) {
            this.otpForm.email = email;
            this.otpForm.code = '';
            this.mode = 'otp';
            this.authErrors = {};
            this.authStatus = 'info';
            this.authMessage = message;
            this.startOtpCooldown(cooldown);
        },

        async submitLogin() {
            if (this.authStatus === 'loading') return;
            this.authErrors = {};
            this.authMessage = '';

            if (!this.loginForm.email.trim()) {
                this.authErrors.email = 'Alamat email wajib diisi.';
            }
            if (!this.loginForm.password) {
                this.authErrors.password = 'Kata sandi wajib diisi.';
            }
            if (Object.keys(this.authErrors).length > 0) {
                this.authStatus = 'error';
                this.authMessage = 'Lengkapi email dan kata sandi Anda.';
                return;
            }

            this.authStatus = 'loading';
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            try {
                const response = await fetch('/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        email: this.loginForm.email.trim(),
                        password: this.loginForm.password,
                        remember: this.loginForm.remember,
                    }),
                });

                const data = await response.json();

                if (response.status === 403 && data.requires_otp) {
                    this.loginForm.password = '';
                    this.enterOtpStep(data.email, data.message, data.resend_cooldown ?? 60);
                    return;
                }

                if (response.status === 422 && data.errors) {
                    const mapped = {};
                    Object.entries(data.errors).forEach(([key, messages]) => {
                        mapped[key] = Array.isArray(messages) ? messages[0] : messages;
                    });
                    this.authErrors = mapped;
                    this.authStatus = 'error';
                    this.authMessage = data.message || 'Email atau kata sandi tidak sesuai.';
                    return;
                }

                if (response.status === 429) {
                    this.authStatus = 'error';
                    this.authMessage = 'Terlalu banyak percobaan login. Silakan tunggu sebentar.';
                    return;
                }

                if (!response.ok || !data.authenticated) {
                    this.authStatus = 'error';
                    this.authMessage = data.message || 'Gagal masuk ke akun.';
                    return;
                }

                window.location.href = this.redirectUrl.includes('plan=')
                    ? this.redirectUrl
                    : (data.redirect_url || this.redirectUrl);
            } catch {
                this.authStatus = 'error';
                this.authMessage = 'Tidak dapat terhubung ke server. Silakan coba lagi.';
            }
        },

        async submitRegister() {
            if (this.authStatus === 'loading') return;
            this.authErrors = {};
            this.authMessage = '';

            if (!this.registerForm.name.trim()) {
                this.authErrors.name = 'Nama lengkap wajib diisi.';
            }
            if (!this.registerForm.email.trim()) {
                this.authErrors.email = 'Alamat email wajib diisi.';
            }
            if (!this.registerForm.password || this.registerForm.password.length < 8) {
                this.authErrors.password = 'Kata sandi minimal 8 karakter.';
            }
            if (this.registerForm.password !== this.registerForm.password_confirmation) {
                this.authErrors.password_confirmation = 'Konfirmasi kata sandi tidak cocok.';
            }
            if (Object.keys(this.authErrors).length > 0) {
                this.authStatus = 'error';
                this.authMessage = 'Periksa kembali data pendaftaran Anda.';
                return;
            }

            this.authStatus = 'loading';
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            try {
                const response = await fetch('/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        name: this.registerForm.name.trim(),
                        email: this.registerForm.email.trim(),
                        password: this.registerForm.password,
                        password_confirmation: this.registerForm.password_confirmation,
                    }),
                });

                const data = await response.json();

                if (response.status === 422 && data.errors) {
                    const mapped = {};
                    Object.entries(data.errors).forEach(([key, messages]) => {
                        mapped[key] = Array.isArray(messages) ? messages[0] : messages;
                    });
                    this.authErrors = mapped;
                    this.authStatus = 'error';
                    this.authMessage = data.message || 'Pendaftaran belum valid.';
                    return;
                }

                if (response.status === 429) {
                    this.authStatus = 'error';
                    this.authMessage = 'Terlalu banyak percobaan pendaftaran. Silakan tunggu sebentar.';
                    return;
                }

                if (data.requires_otp) {
                    this.registerForm.password = '';
                    this.registerForm.password_confirmation = '';
                    this.enterOtpStep(data.email, data.message, data.resend_cooldown ?? 60);
                    return;
                }

                if (!response.ok || !data.authenticated) {
                    this.authStatus = 'error';
                    this.authMessage = data.message || 'Gagal membuat akun.';
                    return;
                }

                window.location.href = this.redirectUrl.includes('plan=')
                    ? this.redirectUrl
                    : (data.redirect_url || this.redirectUrl);
            } catch {
                this.authStatus = 'error';
                this.authMessage = 'Tidak dapat terhubung ke server. Silakan coba lagi.';
            }
        },

        async submitVerifyOtp() {
            if (this.authStatus === 'loading') return;
            this.authErrors = {};
            this.authMessage = '';

            const cleanOtp = this.otpForm.code.replace(/\D/g, '').slice(0, 6);
            this.otpForm.code = cleanOtp;

            if (cleanOtp.length !== 6) {
                this.authErrors.otp = 'Masukkan 6 digit kode OTP dari email Anda.';
                this.authStatus = 'error';
                this.authMessage = 'Kode OTP harus 6 angka.';
                return;
            }

            this.authStatus = 'loading';
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            try {
                const response = await fetch('/register/verify-otp', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        email: this.otpForm.email,
                        otp: cleanOtp,
                    }),
                });

                const data = await response.json();

                if (!response.ok || !data.authenticated) {
                    if (data.errors?.otp) {
                        this.authErrors.otp = Array.isArray(data.errors.otp) ? data.errors.otp[0] : data.errors.otp;
                    }
                    this.authStatus = 'error';
                    this.authMessage = data.message || 'Verifikasi kode OTP gagal.';
                    return;
                }

                window.location.href = this.redirectUrl.includes('plan=')
                    ? this.redirectUrl
                    : (data.redirect_url || this.redirectUrl);
            } catch {
                this.authStatus = 'error';
                this.authMessage = 'Tidak dapat terhubung ke server. Silakan coba lagi.';
            }
        },

        async resendOtp() {
            if (this.authStatus === 'loading' || this.otpCooldown > 0) return;
            this.authErrors = {};
            this.authStatus = 'loading';
            this.authMessage = '';

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            try {
                const response = await fetch('/register/resend-otp', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        email: this.otpForm.email,
                    }),
                });

                const data = await response.json();

                if (response.status === 429) {
                    this.authStatus = 'error';
                    this.authMessage = data.message || 'Mohon tunggu sebelum meminta kode OTP baru.';
                    if (data.resend_cooldown) {
                        this.startOtpCooldown(data.resend_cooldown);
                    }
                    return;
                }

                if (!response.ok) {
                    this.authStatus = 'error';
                    this.authMessage = data.message || 'Gagal mengirim ulang kode OTP.';
                    return;
                }

                this.authStatus = 'info';
                this.authMessage = data.message;
                this.startOtpCooldown(data.resend_cooldown ?? 60);
            } catch {
                this.authStatus = 'error';
                this.authMessage = 'Tidak dapat terhubung ke server. Silakan coba lagi.';
            }
        },
    }));

    Alpine.data('hostaraApp', (config) => ({
        billingCycle: config.defaultCycle || 'monthly',
        selectedPlanSlug: config.defaultPlanSlug || 'business',
        plans: config.plans || {},
        whmcsEnabled: Boolean(config.whmcsEnabled),
        checkoutBaseUrl: config.checkoutBaseUrl || '',
        leadSubmissionEnabled: Boolean(config.leadSubmissionEnabled),

        mobileMenuOpen: false,
        authModalOpen: false,
        authTab: 'login',
        authUser: config.authUser || null,
        pendingOrderAfterAuth: false,
        loginForm: {
            email: '',
            password: '',
            remember: false,
        },
        registerForm: {
            name: '',
            email: '',
            password: '',
            password_confirmation: '',
        },
        otpForm: {
            email: '',
            code: '',
        },
        otpCooldown: 0,
        otpTimerId: null,
        authStatus: 'idle', // idle | loading | info | error
        authMessage: '',
        authErrors: {},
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
            name: config.authUser?.name || '',
            email: config.authUser?.email || '',
            domain: '',
            consent: false,
        },
        leadStatus: 'idle', // idle | loading | success | error
        leadMessage: '',
        leadErrors: {},

        get isAuthenticated() {
            return Boolean(this.authUser);
        },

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

            if (!this.isAuthenticated) {
                window.location.href = `/login?plan=${encodeURIComponent(slug)}`;
                return;
            }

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

        updateCsrfToken(token) {
            if (!token) return;
            const meta = document.querySelector('meta[name="csrf-token"]');
            if (meta) {
                meta.setAttribute('content', token);
            }
        },

        openAuthModal(tab = 'login', fromPlanSelection = false) {
            this.authTab = tab === 'register' ? 'register' : 'login';
            this.pendingOrderAfterAuth = Boolean(fromPlanSelection);
            this.authStatus = 'idle';
            this.authMessage = '';
            this.authErrors = {};
            this.mobileMenuOpen = false;
            this.authModalOpen = true;
        },

        closeAuthModal() {
            this.authModalOpen = false;
            this.pendingOrderAfterAuth = false;
        },

        switchAuthTab(tab) {
            if (tab === 'otp') {
                this.authTab = 'otp';
            } else {
                this.authTab = tab === 'register' ? 'register' : 'login';
            }
            this.authStatus = 'idle';
            this.authMessage = '';
            this.authErrors = {};
        },

        startOtpCooldown(seconds = 60) {
            if (this.otpTimerId) {
                clearInterval(this.otpTimerId);
                this.otpTimerId = null;
            }
            this.otpCooldown = Math.max(0, Number(seconds) || 0);
            if (this.otpCooldown === 0) return;

            this.otpTimerId = setInterval(() => {
                if (this.otpCooldown > 0) {
                    this.otpCooldown -= 1;
                } else {
                    clearInterval(this.otpTimerId);
                    this.otpTimerId = null;
                }
            }, 1000);
        },

        enterOtpStep(email, message, cooldown = 60) {
            this.otpForm.email = email;
            this.otpForm.code = '';
            this.authTab = 'otp';
            this.authErrors = {};
            this.authStatus = 'info';
            this.authMessage = message;
            this.startOtpCooldown(cooldown);
        },

        applyAuthenticatedUser(user, csrfToken) {
            this.authUser = user;
            this.updateCsrfToken(csrfToken);
            if (user) {
                this.leadForm.name = user.name || '';
                this.leadForm.email = user.email || '';
            }
            const shouldScroll = this.pendingOrderAfterAuth;
            this.authModalOpen = false;
            this.pendingOrderAfterAuth = false;

            if (shouldScroll) {
                this.$nextTick(() => {
                    const target = document.getElementById('pesan');
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            }
        },

        async submitLogin() {
            if (this.authStatus === 'loading') return;
            this.authErrors = {};
            this.authMessage = '';

            if (!this.loginForm.email.trim()) {
                this.authErrors.email = 'Alamat email wajib diisi.';
            }
            if (!this.loginForm.password) {
                this.authErrors.password = 'Kata sandi wajib diisi.';
            }
            if (Object.keys(this.authErrors).length > 0) {
                this.authStatus = 'error';
                this.authMessage = 'Lengkapi email dan kata sandi Anda.';
                return;
            }

            this.authStatus = 'loading';
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            try {
                const response = await fetch('/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        email: this.loginForm.email.trim(),
                        password: this.loginForm.password,
                        remember: this.loginForm.remember,
                    }),
                });

                const data = await response.json();

                if (response.status === 401) {
                    this.authUser = null;
                    this.leadStatus = 'error';
                    this.leadMessage = 'Sesi Anda telah berakhir. Silakan login kembali untuk mengirim pemesanan.';
                    this.openAuthModal('login', true);
                    return;
                }

                if (response.status === 422 && data.errors) {
                    const mapped = {};
                    Object.entries(data.errors).forEach(([key, messages]) => {
                        mapped[key] = Array.isArray(messages) ? messages[0] : messages;
                    });
                    this.authErrors = mapped;
                    this.authStatus = 'error';
                    this.authMessage = data.message || 'Email atau kata sandi tidak sesuai.';
                    return;
                }

                if (response.status === 403 && data.requires_otp) {
                    this.loginForm.password = '';
                    this.enterOtpStep(data.email, data.message, data.resend_cooldown ?? 60);
                    return;
                }

                if (response.status === 429) {
                    this.authStatus = 'error';
                    this.authMessage = 'Terlalu banyak percobaan login. Silakan tunggu sebentar.';
                    return;
                }

                if (!response.ok || !data.authenticated) {
                    this.authStatus = 'error';
                    this.authMessage = data.message || 'Gagal masuk ke akun.';
                    return;
                }

                this.loginForm.password = '';
                this.authStatus = 'idle';
                this.applyAuthenticatedUser(data.user, data.csrf_token);
            } catch {
                this.authStatus = 'error';
                this.authMessage = 'Tidak dapat terhubung ke server. Silakan coba lagi.';
            }
        },

        async submitRegister() {
            if (this.authStatus === 'loading') return;
            this.authErrors = {};
            this.authMessage = '';

            if (!this.registerForm.name.trim()) {
                this.authErrors.name = 'Nama lengkap wajib diisi.';
            }
            if (!this.registerForm.email.trim()) {
                this.authErrors.email = 'Alamat email wajib diisi.';
            }
            if (!this.registerForm.password || this.registerForm.password.length < 8) {
                this.authErrors.password = 'Kata sandi minimal 8 karakter.';
            }
            if (this.registerForm.password !== this.registerForm.password_confirmation) {
                this.authErrors.password_confirmation = 'Konfirmasi kata sandi tidak cocok.';
            }
            if (Object.keys(this.authErrors).length > 0) {
                this.authStatus = 'error';
                this.authMessage = 'Periksa kembali data pendaftaran Anda.';
                return;
            }

            this.authStatus = 'loading';
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            try {
                const response = await fetch('/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        name: this.registerForm.name.trim(),
                        email: this.registerForm.email.trim(),
                        password: this.registerForm.password,
                        password_confirmation: this.registerForm.password_confirmation,
                    }),
                });

                const data = await response.json();

                if (response.status === 401) {
                    this.authUser = null;
                    this.leadStatus = 'error';
                    this.leadMessage = 'Sesi Anda telah berakhir. Silakan login kembali untuk mengirim pemesanan.';
                    this.openAuthModal('login', true);
                    return;
                }

                if (response.status === 422 && data.errors) {
                    const mapped = {};
                    Object.entries(data.errors).forEach(([key, messages]) => {
                        mapped[key] = Array.isArray(messages) ? messages[0] : messages;
                    });
                    this.authErrors = mapped;
                    this.authStatus = 'error';
                    this.authMessage = data.message || 'Pendaftaran belum valid.';
                    return;
                }

                if (response.status === 403 && data.requires_otp) {
                    this.loginForm.password = '';
                    this.enterOtpStep(data.email, data.message, data.resend_cooldown ?? 60);
                    return;
                }

                if (response.status === 429) {
                    this.authStatus = 'error';
                    this.authMessage = 'Terlalu banyak percobaan pendaftaran. Silakan tunggu sebentar.';
                    return;
                }

                if (data.requires_otp) {
                    this.registerForm.password = '';
                    this.registerForm.password_confirmation = '';
                    this.enterOtpStep(data.email, data.message, data.resend_cooldown ?? 60);
                    return;
                }

                if (!response.ok || !data.authenticated) {
                    this.authStatus = 'error';
                    this.authMessage = data.message || 'Gagal membuat akun.';
                    return;
                }

                this.registerForm.password = '';
                this.registerForm.password_confirmation = '';
                this.authStatus = 'idle';
                this.applyAuthenticatedUser(data.user, data.csrf_token);
            } catch {
                this.authStatus = 'error';
                this.authMessage = 'Tidak dapat terhubung ke server. Silakan coba lagi.';
            }
        },

        async submitVerifyOtp() {
            if (this.authStatus === 'loading') return;
            this.authErrors = {};
            this.authMessage = '';

            const cleanOtp = this.otpForm.code.replace(/\D/g, '').slice(0, 6);
            this.otpForm.code = cleanOtp;

            if (cleanOtp.length !== 6) {
                this.authErrors.otp = 'Masukkan 6 digit kode OTP dari email Anda.';
                this.authStatus = 'error';
                this.authMessage = 'Kode OTP harus 6 angka.';
                return;
            }

            this.authStatus = 'loading';
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            try {
                const response = await fetch('/register/verify-otp', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        email: this.otpForm.email,
                        otp: cleanOtp,
                    }),
                });

                const data = await response.json();

                if (!response.ok || !data.authenticated) {
                    if (data.errors?.otp) {
                        this.authErrors.otp = Array.isArray(data.errors.otp) ? data.errors.otp[0] : data.errors.otp;
                    }
                    this.authStatus = 'error';
                    this.authMessage = data.message || 'Verifikasi kode OTP gagal.';
                    return;
                }

                if (this.otpTimerId) {
                    clearInterval(this.otpTimerId);
                    this.otpTimerId = null;
                }
                this.otpForm.code = '';
                this.authStatus = 'idle';
                this.applyAuthenticatedUser(data.user, data.csrf_token);
            } catch {
                this.authStatus = 'error';
                this.authMessage = 'Tidak dapat terhubung ke server. Silakan coba lagi.';
            }
        },

        async resendOtp() {
            if (this.authStatus === 'loading' || this.otpCooldown > 0) return;
            this.authErrors = {};
            this.authStatus = 'loading';
            this.authMessage = '';

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            try {
                const response = await fetch('/register/resend-otp', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        email: this.otpForm.email,
                    }),
                });

                const data = await response.json();

                if (response.status === 429) {
                    this.authStatus = 'error';
                    this.authMessage = data.message || 'Mohon tunggu sebelum meminta kode OTP baru.';
                    if (data.resend_cooldown) {
                        this.startOtpCooldown(data.resend_cooldown);
                    }
                    return;
                }

                if (!response.ok) {
                    this.authStatus = 'error';
                    this.authMessage = data.message || 'Gagal mengirim ulang kode OTP.';
                    return;
                }

                this.authStatus = 'info';
                this.authMessage = data.message;
                this.startOtpCooldown(data.resend_cooldown ?? 60);
            } catch {
                this.authStatus = 'error';
                this.authMessage = 'Tidak dapat terhubung ke server. Silakan coba lagi.';
            }
        },

        async logout() {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            try {
                const response = await fetch('/logout', {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                });
                const data = await response.json();
                this.updateCsrfToken(data.csrf_token);
            } catch {
                // Keep client state reset even if network fails
            }
            this.authUser = null;
            this.leadForm.name = '';
            this.leadForm.email = '';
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

                if (response.status === 401) {
                    this.authUser = null;
                    this.leadStatus = 'error';
                    this.leadMessage = 'Sesi Anda telah berakhir. Silakan login kembali untuk mengirim pemesanan.';
                    this.openAuthModal('login', true);
                    return;
                }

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

                if (response.status === 403 && data.requires_otp) {
                    this.loginForm.password = '';
                    this.enterOtpStep(data.email, data.message, data.resend_cooldown ?? 60);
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
    initHeroCursorMotion();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', onReady);
} else {
    onReady();
}
