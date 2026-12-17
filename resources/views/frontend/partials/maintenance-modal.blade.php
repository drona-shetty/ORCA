<style>
    /* ORCA Maintenance Announcement Modal */
    #orca-maintenance-modal {
        --orca-red: #e31f24;
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 15, 15, 0.72);
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
    }
    #orca-maintenance-modal.is-visible {
        display: flex;
        animation: orcaFadeIn 0.3s ease;
    }
    .orca-maintenance-card {
        position: relative;
        width: 100%;
        max-width: 570px;
        overflow: hidden;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 25px 80px rgba(0, 0, 0, 0.25);
        animation: orcaModalIn 0.4s ease;
    }
    .orca-maintenance-top {
        height: 6px;
        background: var(--orca-red);
    }
    .orca-maintenance-content {
        padding: 45px 48px 40px;
        text-align: center;
    }
    .orca-maintenance-icon {
        width: 76px;
        height: 76px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        background: #fff0f0;
        border-radius: 50%;
        color: var(--orca-red);
    }
    .orca-maintenance-icon svg {
        width: 38px;
        height: 38px;
    }
    .orca-maintenance-label {
        display: inline-block;
        margin-bottom: 14px;
        color: var(--orca-red);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
    }
    .orca-maintenance-title {
        margin: 0 0 20px;
        color: #191919;
        font-family: inherit;
        font-size: 30px;
        font-weight: 700;
        line-height: 1.3;
    }
    .orca-maintenance-divider {
        width: 48px;
        height: 3px;
        margin: 0 auto 23px;
        background: var(--orca-red);
    }
    .orca-maintenance-message {
        margin: 0;
        color: #666;
        font-size: 14px;
        line-height: 1.85;
    }
    .orca-maintenance-message p {
        margin: 0 0 14px;
    }
    .orca-maintenance-thanks {
        margin-top: 22px;
        color: #292929;
        font-size: 14px;
        font-weight: 600;
    }
    .orca-maintenance-signature {
        margin-top: 8px;
        color: var(--orca-red);
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }
    .orca-maintenance-button {
        display: inline-block;
        margin-top: 27px;
        padding: 13px 32px;
        border: none;
        border-radius: 4px;
        background: var(--orca-red);
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.5px;
        cursor: pointer;
        transition: all 0.25s ease;
    }
    .orca-maintenance-button:hover {
        background: #bd171c;
        transform: translateY(-2px);
        color: #fff;
    }
    .orca-maintenance-close {
        position: absolute;
        top: 17px;
        right: 19px;
        width: 34px;
        height: 34px;
        border: none;
        border-radius: 50%;
        background: #f5f5f5;
        color: #555;
        font-size: 22px;
        line-height: 1;
        cursor: pointer;
        transition: 0.2s ease;
    }
    .orca-maintenance-close:hover {
        background: #ffe5e5;
        color: var(--orca-red);
    }
    @keyframes orcaFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes orcaModalIn {
        from {
            opacity: 0;
            transform: translateY(20px) scale(0.98);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    @media (max-width: 576px) {
        #orca-maintenance-modal {
            padding: 15px;
        }
        .orca-maintenance-content {
            padding: 42px 25px 32px;
        }
        .orca-maintenance-title {
            font-size: 24px;
        }
        .orca-maintenance-message {
            font-size: 13px;
        }
    }
    @media (prefers-reduced-motion: reduce) {
        #orca-maintenance-modal,
        .orca-maintenance-card {
            animation: none;
        }
    }
</style>
<div id="orca-maintenance-modal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="orca-maintenance-title"
     aria-describedby="orca-maintenance-description">
    <div class="orca-maintenance-card">
        <div class="orca-maintenance-top"></div>
        <button type="button"
                class="orca-maintenance-close"
                id="orca-maintenance-close"
                aria-label="Close announcement">
            &times;
        </button>
        <div class="orca-maintenance-content">
            <!-- Maintenance icon -->
            <div class="orca-maintenance-icon">
                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.5"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="M14.7 6.3a5 5 0 0 0-6.4 6.4L3 18l3 3 5.3-5.3a5 5 0 0 0 6.4-6.4l-3.2 3.2-3-3z"/>
                    <path d="M16 5l3-3"/>
                </svg>
            </div>
            <div class="orca-maintenance-label">
                ORCA · Website Announcement
            </div>
            <h2 class="orca-maintenance-title"
                id="orca-maintenance-title">
                We're Updating Our Website!
            </h2>
            <div class="orca-maintenance-divider"></div>
            <div class="orca-maintenance-message"
                 id="orca-maintenance-description">
                <p>
                    We are currently undertaking our annual website
                    maintenance and design updates to improve your
                    browsing experience.
                </p>
                <p>
                    While our website team is aiming to ensure a smooth
                    and seamless experience throughout this process,
                    you may encounter occasional browsing issues or
                    temporary disruptions as updates are rolled out.
                </p>
                <p>
                    We appreciate your patience and understanding
                    as we work to make our website better.
                </p>
            </div>
            <div class="orca-maintenance-thanks">
                Thank you for staying with us!
            </div>
            <div class="orca-maintenance-signature">
                Team ORCA
            </div>
            <button type="button"
                    class="orca-maintenance-button"
                    id="orca-maintenance-continue">
                Continue Browsing
            </button>
        </div>
    </div>
</div>
<script>
(function () {
    const modal = document.getElementById('orca-maintenance-modal');
    if (!modal) return;
    const closeButton = document.getElementById('orca-maintenance-close');
    const continueButton = document.getElementById('orca-maintenance-continue');
    const card = modal.querySelector('.orca-maintenance-card');
    const storageKey = 'orca_maintenance_notice_seen';
    function closeModal() {
        modal.classList.remove('is-visible');
        document.body.style.overflow = '';
        sessionStorage.setItem(storageKey, 'true');
    }
    if (sessionStorage.getItem(storageKey) !== 'true') {
        setTimeout(function () {
            modal.classList.add('is-visible');
            document.body.style.overflow = 'hidden';
            closeButton.focus();
        }, 700);
    }
    closeButton.addEventListener('click', closeModal);
    continueButton.addEventListener('click', closeModal);
    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });
    document.addEventListener('keydown', function (event) {
        if (
            event.key === 'Escape' &&
            modal.classList.contains('is-visible')
        ) {
            closeModal();
        }
    });
})();
</script>
