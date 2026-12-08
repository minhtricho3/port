document.addEventListener('DOMContentLoaded', () => {
    initToast();
    initCopyButtons();
    initModals();
    initPhotoUploadPreview();
    initAvatarUploadPreview();
    initProjectImagePreview();
    initGalleryFilter();
    initLightbox();
    initCyberTerminal();
});

function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const toast = document.createElement('div');
    const isError = type === 'error';
    toast.className = `pointer-events-auto flex items-center gap-3 rounded-xl border px-4 py-3 text-sm font-medium shadow-2xl backdrop-blur-md transition-all duration-300 translate-y-2 opacity-0 ${
        isError
            ? 'border-rose-500/40 bg-slate-950/95 text-rose-200'
            : 'border-emerald-500/40 bg-slate-950/95 text-emerald-200'
    }`;

    const icon = isError
        ? '<svg class="h-4 w-4 shrink-0 text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" /></svg>'
        : '<svg class="h-4 w-4 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>';

    toast.innerHTML = `${icon}<span></span>`;
    toast.querySelector('span').textContent = message;
    container.appendChild(toast);

    requestAnimationFrame(() => {
        toast.classList.remove('translate-y-2', 'opacity-0');
    });

    setTimeout(() => {
        toast.classList.add('translate-y-2', 'opacity-0');
        setTimeout(() => toast.remove(), 300);
    }, 3200);
}

window.showPortfolioToast = showToast;

function initToast() {
    const flash = document.getElementById('flash-toast-data');
    if (!flash) return;
    const message = flash.dataset.message;
    const type = flash.dataset.type || 'success';
    if (message) {
        showToast(message, type);
    }
}

async function copyTextToClipboard(text) {
    if (navigator.clipboard && window.isSecureContext) {
        await navigator.clipboard.writeText(text);
        return true;
    }

    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.style.position = 'fixed';
    textarea.style.left = '-9999px';
    document.body.appendChild(textarea);
    textarea.focus();
    textarea.select();
    const ok = document.execCommand('copy');
    document.body.removeChild(textarea);
    return ok;
}

function initCopyButtons() {
    document.querySelectorAll('[data-copy-text]').forEach((el) => {
        el.addEventListener('click', async (event) => {
            event.preventDefault();
            const text = el.dataset.copyText;
            const label = el.dataset.copyLabel || text;

            try {
                await copyTextToClipboard(text);
                showToast(`Đã sao chép ${label}: ${text}`);

                const statusTarget = el.querySelector('[data-copy-status]');
                if (statusTarget) {
                    const original = statusTarget.dataset.originalText || statusTarget.textContent;
                    statusTarget.dataset.originalText = original;
                    statusTarget.textContent = 'Đã copy!';
                    statusTarget.classList.add('text-emerald-300');

                    clearTimeout(el._copyTimer);
                    el._copyTimer = setTimeout(() => {
                        statusTarget.textContent = original;
                        statusTarget.classList.remove('text-emerald-300');
                    }, 1800);
                }
            } catch {
                showToast(`Không thể tự copy. Hãy copy thủ công: ${text}`, 'error');
            }
        });
    });
}

function initModals() {
    const openModal = (modalId) => {
        const modal = document.getElementById(modalId);
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    };

    const closeModal = (modal) => {
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        const anyOpen = document.querySelector('[data-modal]:not(.hidden)');
        if (!anyOpen) {
            document.body.classList.remove('overflow-hidden');
        }
    };

    document.querySelectorAll('[data-open-modal]').forEach((btn) => {
        btn.addEventListener('click', () => openModal(btn.dataset.openModal));
    });

    document.querySelectorAll('[data-close-modal]').forEach((btn) => {
        btn.addEventListener('click', () => closeModal(btn.closest('[data-modal]')));
    });

    document.querySelectorAll('[data-modal]').forEach((modal) => {
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal(modal);
            }
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            document.querySelectorAll('[data-modal]:not(.hidden)').forEach((modal) => closeModal(modal));
        }
    });
}

function bindImageDropzone({ inputId, dropzoneId, previewWrapperId, previewImgId, fileNameId }) {
    const input = document.getElementById(inputId);
    const dropzone = document.getElementById(dropzoneId);
    const previewWrapper = document.getElementById(previewWrapperId);
    const previewImg = document.getElementById(previewImgId);
    const fileName = document.getElementById(fileNameId);

    if (!input) return;

    const handleFiles = (files) => {
        if (!files || !files.length) return;
        const file = files[0];
        if (!file.type.startsWith('image/')) {
            showToast('Vui lòng chỉ chọn file hình ảnh (JPG, PNG, WEBP, GIF).', 'error');
            return;
        }

        const reader = new FileReader();
        reader.onload = (e) => {
            if (previewImg) previewImg.src = e.target.result;
            if (previewWrapper) previewWrapper.classList.remove('hidden');
            if (fileName) {
                const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
                fileName.textContent = `${file.name} (${sizeMb} MB)`;
            }
        };
        reader.readAsDataURL(file);
    };

    input.addEventListener('change', () => handleFiles(input.files));

    if (dropzone) {
        ['dragenter', 'dragover'].forEach((evt) => {
            dropzone.addEventListener(evt, (e) => {
                e.preventDefault();
                dropzone.classList.add('border-emerald-400', 'bg-emerald-500/10');
            });
        });

        ['dragleave', 'drop'].forEach((evt) => {
            dropzone.addEventListener(evt, (e) => {
                e.preventDefault();
                dropzone.classList.remove('border-emerald-400', 'bg-emerald-500/10');
            });
        });

        dropzone.addEventListener('drop', (e) => {
            const files = e.dataTransfer?.files;
            if (files && files.length) {
                input.files = files;
                handleFiles(files);
            }
        });
    }
}

function initPhotoUploadPreview() {
    bindImageDropzone({
        inputId: 'gallery-photo-input',
        dropzoneId: 'gallery-dropzone',
        previewWrapperId: 'gallery-preview-wrapper',
        previewImgId: 'gallery-preview-img',
        fileNameId: 'gallery-preview-name',
    });
}

function initAvatarUploadPreview() {
    bindImageDropzone({
        inputId: 'avatar-file-input',
        dropzoneId: 'avatar-dropzone',
        previewWrapperId: 'avatar-preview-wrapper',
        previewImgId: 'avatar-preview-img',
        fileNameId: 'avatar-preview-name',
    });
}

function initProjectImagePreview() {
    bindImageDropzone({
        inputId: 'project-image-input',
        dropzoneId: 'project-dropzone',
        previewWrapperId: 'project-preview-wrapper',
        previewImgId: 'project-preview-img',
        fileNameId: 'project-preview-name',
    });
}

function initGalleryFilter() {
    const buttons = document.querySelectorAll('[data-gallery-filter]');
    const cards = document.querySelectorAll('[data-photo-card]');
    if (!buttons.length || !cards.length) return;

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const selected = btn.dataset.galleryFilter;

            buttons.forEach((b) => {
                b.classList.remove('bg-emerald-500/20', 'text-emerald-300', 'border-emerald-500/40');
                b.classList.add('bg-slate-900/70', 'text-slate-400', 'border-slate-800');
            });

            btn.classList.remove('bg-slate-900/70', 'text-slate-400', 'border-slate-800');
            btn.classList.add('bg-emerald-500/20', 'text-emerald-300', 'border-emerald-500/40');

            cards.forEach((card) => {
                const match = selected === 'all' || card.dataset.photoCategory === selected;
                card.classList.toggle('hidden', !match);
            });
        });
    });
}

function initLightbox() {
    const modal = document.getElementById('lightbox-modal');
    const img = document.getElementById('lightbox-img');
    const title = document.getElementById('lightbox-title');
    const category = document.getElementById('lightbox-category');
    const caption = document.getElementById('lightbox-caption');
    const date = document.getElementById('lightbox-date');

    if (!modal || !img) return;

    document.querySelectorAll('[data-lightbox-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            img.src = trigger.dataset.src || '';
            img.alt = trigger.dataset.title || '';
            title.textContent = trigger.dataset.title || '';
            category.textContent = trigger.dataset.category || '';
            caption.textContent = trigger.dataset.caption || 'Không có mô tả thêm.';
            date.textContent = trigger.dataset.date || '';

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        });
    });
}

function initCyberTerminal() {
    const output = document.getElementById('terminal-output');
    const form = document.getElementById('terminal-form');
    const input = document.getElementById('terminal-input');
    const dataEl = document.getElementById('terminal-profile-data');

    if (!output || !form || !input || !dataEl) return;

    let profileData = {};
    try {
        profileData = JSON.parse(dataEl.textContent || '{}');
    } catch {
        profileData = {};
    }

    const appendLine = (text, colorClass = 'text-slate-300') => {
        const line = document.createElement('div');
        line.className = `leading-relaxed whitespace-pre-wrap break-words ${colorClass}`;
        line.textContent = text;
        output.appendChild(line);
        output.scrollTop = output.scrollHeight;
    };

    const runCommand = async (rawCmd) => {
        const cmd = rawCmd.trim().toLowerCase();
        if (!cmd) return;

        appendLine(`tri@sec-lab:~$ ${rawCmd.trim()}`, 'text-emerald-400 font-semibold');

        switch (cmd) {
            case 'help':
                appendLine(
                    'Các lệnh hỗ trợ:\n' +
                    '  whoami    - Thông tin cơ bản về Đặng Minh Trí\n' +
                    '  hobbies   - Sở thích & lĩnh vực quan tâm\n' +
                    '  skills    - Công nghệ & kỹ năng bảo mật\n' +
                    '  contact   - Thông tin liên hệ (FB, Discord, Mail)\n' +
                    '  discord   - Copy nhanh Discord (osa_vhl)\n' +
                    '  clear     - Xóa màn hình terminal',
                    'text-cyan-300'
                );
                break;

            case 'whoami':
                appendLine(
                    `Họ tên    : ${profileData.fullName || 'Đặng Minh Trí'} (${profileData.displayName || 'Tri Dang'})\n` +
                    `Ngày sinh : ${profileData.birthday || '16/12/20xx'}\n` +
                    `Vai trò   : ${profileData.headline || 'Developer • Bảo mật & An ninh mạng'}\n` +
                    `Trạng thái: ${profileData.status || 'Online'}`,
                    'text-slate-200'
                );
                break;

            case 'hobbies':
                appendLine(
                    'Sở thích: ' + (profileData.hobbies || ['Code', 'Bảo mật', 'An ninh mạng']).join(' • '),
                    'text-emerald-300'
                );
                break;

            case 'skills':
                appendLine(
                    '[DEV] PHP, Laravel, Python, JavaScript, Tailwind CSS, SQL\n' +
                    '[SEC] OWASP Top 10, Network Security, Kali Linux, Burp Suite, Wireshark, Nmap, CTF',
                    'text-cyan-300'
                );
                break;

            case 'contact':
                appendLine(
                    `Facebook : ${profileData.facebook || 'facebook.com/vhlosa'}\n` +
                    `Discord  : ${profileData.discord || 'osa_vhl'} (gõ "discord" để copy)\n` +
                    `Email    : ${profileData.email || 'triclone1234@gmail.com'}`,
                    'text-slate-200'
                );
                break;

            case 'discord': {
                const handle = profileData.discord || 'osa_vhl';
                try {
                    await copyTextToClipboard(handle);
                    appendLine(`[OK] Đã sao chép Discord "${handle}" vào clipboard!`, 'text-emerald-300');
                    showToast(`Đã sao chép Discord: ${handle}`);
                } catch {
                    appendLine(`Discord: ${handle}`, 'text-emerald-300');
                }
                break;
            }

            case 'clear':
                output.innerHTML = '';
                break;

            default:
                appendLine(`bash: ${cmd}: command not found — gõ "help" để xem danh sách lệnh.`, 'text-rose-400');
        }
    };

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        runCommand(input.value);
        input.value = '';
    });

    document.querySelectorAll('[data-terminal-cmd]').forEach((chip) => {
        chip.addEventListener('click', () => {
            runCommand(chip.dataset.terminalCmd);
            input.focus();
        });
    });
}
