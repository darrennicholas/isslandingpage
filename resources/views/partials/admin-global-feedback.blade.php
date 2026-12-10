<style>
    .admin-loading-modal,
    .admin-sweet-alert {
        position: fixed;
        inset: 0;
        z-index: 1500;
        display: grid;
        place-items: center;
        padding: 20px;
        background: rgba(16, 29, 51, 0.32);
        -webkit-backdrop-filter: blur(2px);
        backdrop-filter: blur(2px);
    }

    .admin-loading-modal[hidden],
    .admin-sweet-alert[hidden] {
        display: none;
    }

    .admin-loading-modal__dialog {
        display: flex;
        align-items: center;
        gap: 20px;
        width: min(400px, 100%);
        min-height: 86px;
        padding: 28px 32px;
        border: 1px solid rgba(255, 255, 255, 0.7);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 18px 50px rgba(18, 36, 66, 0.2);
    }

    .admin-loading-modal__spinner {
        flex: 0 0 48px;
        width: 48px;
        height: 48px;
        border: 4px solid #e5ecff;
        border-top-color: #0b6b4f;
        border-radius: 50%;
        animation: admin-spinner-rotation 0.75s linear infinite;
    }

    .admin-loading-modal__copy {
        display: grid;
        gap: 4px;
    }

    .admin-loading-modal__copy strong {
        color: #243550;
        font-size: 20px;
        font-weight: 800;
    }

    .admin-loading-modal__copy small {
        color: #7f8ba0;
        font-size: 15px;
        line-height: 1.5;
    }

    @keyframes admin-spinner-rotation {
        to { transform: rotate(360deg); }
    }

    .admin-sweet-alert {
        z-index: 1510;
    }

    .admin-sweet-alert__dialog {
        width: min(480px, 100%);
        padding: 38px 32px 32px;
        border: 1px solid #edf1f7;
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 22px 65px rgba(18, 36, 66, 0.23);
        text-align: center;
        animation: admin-sweet-alert-in 0.18s ease-out;
    }

    .admin-sweet-alert__icon {
        display: grid;
        place-items: center;
        width: 88px;
        height: 88px;
        margin: 0 auto 22px;
        border: 4px solid #d8f4e6;
        border-radius: 50%;
        color: #16a765;
    }

    .admin-sweet-alert__symbol {
        display: none;
        width: 52px;
        height: 52px;
    }

    .admin-sweet-alert[data-state="success"] .admin-sweet-alert__symbol--success,
    .admin-sweet-alert[data-state="error"] .admin-sweet-alert__symbol--error,
    .admin-sweet-alert[data-state="info"] .admin-sweet-alert__symbol--info,
    .admin-sweet-alert[data-state="warning"] .admin-sweet-alert__symbol--warning {
        display: block;
    }

    .admin-sweet-alert[data-state="info"] .admin-sweet-alert__icon {
        color: #315bd5;
        border-color: #dbe7ff;
    }

    .admin-sweet-alert[data-state="error"] .admin-sweet-alert__icon {
        color: #d84b5b;
        border-color: #fde0e3;
    }

    .admin-sweet-alert[data-state="warning"] .admin-sweet-alert__icon {
        color: #dc3545;
        border-color: #ffd5d8;
        background: #fff5f5;
    }

    .admin-sweet-alert__dialog h2 {
        margin: 0;
        color: #26364e;
        font-size: 24px;
        font-weight: 800;
    }

    .admin-sweet-alert__dialog p {
        margin: 12px 0 25px;
        color: #64748b;
        font-size: 16px;
        line-height: 1.6;
    }

    .admin-sweet-alert__actions {
        display: flex;
        justify-content: center;
        gap: 12px;
    }

    .admin-sweet-alert__actions [hidden] {
        display: none;
    }

    .admin-sweet-alert__actions button {
        min-width: 120px;
        min-height: 46px;
        padding: 0 18px;
        border: 1px solid #dce5ee;
        border-radius: 10px;
        background: #fff;
        color: #334155;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s ease;
    }

    .admin-sweet-alert__actions button:hover {
        background: #f6f9fb;
    }

    .admin-sweet-alert__actions .admin-sweet-alert__confirm {
        border-color: #0b6b4f;
        background: #0b6b4f;
        color: #fff;
    }

    .admin-sweet-alert__actions .admin-sweet-alert__confirm:hover {
        background: #095840;
    }

    @keyframes admin-sweet-alert-in {
        from { opacity: 0; transform: translateY(6px) scale(0.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    @media (max-width: 640px) {
        .admin-loading-modal__dialog {
            gap: 14px;
            padding: 20px;
        }

        .admin-loading-modal__spinner {
            flex-basis: 34px;
            width: 34px;
            height: 34px;
            border-width: 3px;
        }

        .admin-loading-modal__copy strong {
            font-size: 16px;
        }

        .admin-loading-modal__copy small {
            font-size: 12px;
        }

        .admin-sweet-alert__dialog {
            padding: 28px 20px 24px;
        }

        .admin-sweet-alert__dialog h2 {
            font-size: 20px;
        }

        .admin-sweet-alert__dialog p {
            font-size: 14px;
        }
    }
</style>

<div class="admin-loading-modal" data-global-loading hidden aria-live="polite" aria-busy="true">
    <div class="admin-loading-modal__dialog" role="status">
        <span class="admin-loading-modal__spinner" aria-hidden="true"></span>
        <span class="admin-loading-modal__copy">
            <strong>{{ __('Mohon tunggu') }}</strong>
            <small data-global-loading-message>{{ __('Memproses permintaan...') }}</small>
        </span>
    </div>
</div>

<div class="admin-sweet-alert" data-sweet-alert hidden>
    <section class="admin-sweet-alert__dialog" role="alertdialog" aria-modal="true" aria-labelledby="admin-sweet-alert-title" aria-describedby="admin-sweet-alert-message">
        <span class="admin-sweet-alert__icon" aria-hidden="true">
            <svg class="admin-sweet-alert__symbol admin-sweet-alert__symbol--success" viewBox="0 0 48 48" fill="none"><path d="M11 24.5 20 33l17-18" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            <svg class="admin-sweet-alert__symbol admin-sweet-alert__symbol--error" viewBox="0 0 48 48" fill="none"><path d="M15 15 33 33M33 15 15 33" stroke="currentColor" stroke-width="4" stroke-linecap="round"></path></svg>
            <svg class="admin-sweet-alert__symbol admin-sweet-alert__symbol--info" viewBox="0 0 48 48" fill="none"><path d="M24 21v13M24 14h.01" stroke="currentColor" stroke-width="4" stroke-linecap="round"></path></svg>
            <svg class="admin-sweet-alert__symbol admin-sweet-alert__symbol--warning" viewBox="0 0 48 48" fill="none"><path d="M24 11v17M24 36h.01" stroke="currentColor" stroke-width="4" stroke-linecap="round"></path></svg>
        </span>
        <h2 id="admin-sweet-alert-title" data-sweet-alert-title>{{ __('Berhasil') }}</h2>
        <p id="admin-sweet-alert-message" data-sweet-alert-message></p>
        <div class="admin-sweet-alert__actions">
            <button class="admin-sweet-alert__cancel" type="button" data-sweet-alert-cancel hidden>{{ __('Batal') }}</button>
            <button class="admin-sweet-alert__confirm" type="button" data-sweet-alert-confirm>{{ __('Oke') }}</button>
        </div>
    </section>
</div>

@if (session('status'))
    <span data-admin-flash-success="{{ session('status') }}" hidden></span>
@endif

@if (isset($errors) && $errors->any())
    <span data-admin-flash-error="{{ $errors->first() }}" hidden></span>
@endif

<script>
    (() => {
        const loading = document.querySelector('[data-global-loading]');
        const loadingMessage = document.querySelector('[data-global-loading-message]');
        const alertBox = document.querySelector('[data-sweet-alert]');
        let alertResolver = null;

        const hideLoading = () => {
            if (loading) loading.hidden = true;
        };

        const showLoading = (message = '{{ __('Memproses permintaan...') }}') => {
            if (loadingMessage) loadingMessage.textContent = message;
            if (loading) loading.hidden = false;
        };

        const closeAlert = (value = false) => {
            if (alertBox) alertBox.hidden = true;
            const resolver = alertResolver;
            alertResolver = null;
            if (resolver) resolver(value);
        };

        const showAlert = ({
            icon = 'success',
            title = '{{ __('Berhasil') }}',
            text = '',
            showCancel = false,
            confirmText = '{{ __('Oke') }}',
            cancelText = '{{ __('Batal') }}',
        } = {}) => new Promise((resolve) => {
            hideLoading();

            if (!alertBox) {
                if (!showCancel) window.alert(text || title);
                resolve(!showCancel);
                return;
            }

            const titleNode = alertBox.querySelector('[data-sweet-alert-title]');
            const messageNode = alertBox.querySelector('[data-sweet-alert-message]');
            const confirmNode = alertBox.querySelector('[data-sweet-alert-confirm]');
            const cancelNode = alertBox.querySelector('[data-sweet-alert-cancel]');

            alertResolver = resolve;
            alertBox.dataset.state = icon;
            if (titleNode) titleNode.textContent = title;
            if (messageNode) messageNode.textContent = text;
            if (confirmNode) confirmNode.textContent = confirmText;
            if (cancelNode) {
                cancelNode.textContent = cancelText;
                cancelNode.hidden = !showCancel;
            }
            alertBox.hidden = false;
            (showCancel ? cancelNode : confirmNode)?.focus();
        });

        document.querySelector('[data-sweet-alert-confirm]')?.addEventListener('click', () => closeAlert(true));
        document.querySelector('[data-sweet-alert-cancel]')?.addEventListener('click', () => closeAlert(false));

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && alertBox && !alertBox.hidden) {
                event.preventDefault();
                closeAlert(false);
            }
        });

        document.addEventListener('click', (event) => {
            const link = event.target.closest('a[href]');
            if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
            if (link.target === '_blank' || link.hasAttribute('download')) return;

            const url = new URL(link.href, window.location.href);
            if (url.origin !== window.location.origin || !url.pathname.startsWith('/admin')) return;
            if (url.pathname === window.location.pathname && url.search === window.location.search) return;

            showLoading('{{ __('Memuat halaman CMS...') }}');
        });

        document.addEventListener('submit', (event) => {
            const form = event.target;
            if (!(form instanceof HTMLFormElement) || form.dataset.globalNoLoading === '1') return;

            const inlineHandler = form.getAttribute('onsubmit') || '';

            if (inlineHandler.includes('confirm(') && form.dataset.globalConfirmed !== '1') {
                event.preventDefault();
                event.stopImmediatePropagation();

                const method = (form.querySelector('[name="_method"]')?.value || form.method || '').toUpperCase();
                const isDelete = method === 'DELETE';
                let message = isDelete
                    ? '{{ __('Data ini akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.') }}'
                    : '{{ __('Lanjutkan tindakan ini?') }}';

                showAlert({
                    icon: 'warning',
                    title: isDelete ? '{{ __('Hapus data?') }}' : '{{ __('Konfirmasi tindakan') }}',
                    text: message,
                    showCancel: true,
                    confirmText: isDelete ? '{{ __('Ya, hapus') }}' : '{{ __('Ya, lanjutkan') }}',
                    cancelText: '{{ __('Batal') }}',
                }).then((confirmed) => {
                    if (!confirmed) return;
                    form.dataset.globalConfirmed = '1';
                    showLoading('{{ __('Memproses permintaan...') }}');
                    form.submit();
                });

                return;
            }

            if (!event.defaultPrevented) {
                showLoading('{{ __('Memproses permintaan...') }}');
            }
        }, true);

        window.addEventListener('pageshow', hideLoading);

        const flashSuccess = document.querySelector('[data-admin-flash-success]')?.dataset.adminFlashSuccess;
        const flashError = document.querySelector('[data-admin-flash-error]')?.dataset.adminFlashError;

        if (flashSuccess) {
            showAlert({ icon: 'success', title: '{{ __('Berhasil') }}', text: flashSuccess });
        } else if (flashError) {
            showAlert({ icon: 'error', title: '{{ __('Periksa kembali') }}', text: flashError });
        }
    })();
</script>
