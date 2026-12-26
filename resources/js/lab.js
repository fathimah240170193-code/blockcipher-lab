import Chart from 'chart.js/auto';

const csrfToken = () =>
    document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

const textEncoder = new TextEncoder();

export function utf8ByteLength(value) {
    return textEncoder.encode(value || '').length;
}

export async function apiPost(url, payload = {}) {
    const response = await fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken(),
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: JSON.stringify(payload),
    });

    const json = await response.json().catch(() => ({
        ok: false,
        message: 'Terjadi kesalahan saat membaca respons server.',
    }));

    if (!response.ok) {
        const firstValidation =
            json?.errors && typeof json.errors === 'object'
                ? Object.values(json.errors).flat()[0]
                : null;
        throw new Error(firstValidation || json?.message || `Permintaan gagal (HTTP ${response.status}).`);
    }

    return json;
}

export function showToast(message, type = 'success') {
    const stack = document.getElementById('toast-stack');
    if (!stack) return;

    const palette = {
        success: 'border-emerald-200 bg-white text-emerald-900',
        error: 'border-rose-200 bg-white text-rose-900',
        info: 'border-cyan-200 bg-white text-slate-800',
        warning: 'border-amber-200 bg-white text-amber-900',
    };

    const dotColor = {
        success: 'bg-emerald-500',
        error: 'bg-rose-500',
        info: 'bg-cyan-500',
        warning: 'bg-amber-500',
    };

    const el = document.createElement('div');
    el.className = `pointer-events-auto flex items-start gap-2.5 rounded-xl border px-4 py-3 text-sm font-medium shadow-lg transition-all duration-300 translate-y-2 opacity-0 ${palette[type] || palette.info}`;
    el.setAttribute('role', 'status');

    const dot = document.createElement('span');
    dot.className = `mt-1.5 h-2 w-2 shrink-0 rounded-full ${dotColor[type] || dotColor.info}`;

    const text = document.createElement('span');
    text.textContent = message;

    el.append(dot, text);
    stack.appendChild(el);

    requestAnimationFrame(() => {
        el.classList.remove('translate-y-2', 'opacity-0');
    });

    setTimeout(() => {
        el.classList.add('opacity-0', 'translate-y-2');
        setTimeout(() => el.remove(), 300);
    }, 3400);
}

export async function copyText(text, label = 'Teks') {
    if (!text || text === '—') {
        showToast(`Belum ada ${label.toLowerCase()} untuk disalin.`, 'warning');
        return false;
    }

    try {
        await navigator.clipboard.writeText(text);
        showToast(`${label} berhasil disalin.`, 'success');
        return true;
    } catch {
        const helper = document.createElement('textarea');
        helper.value = text;
        helper.style.position = 'fixed';
        helper.style.opacity = '0';
        document.body.appendChild(helper);
        helper.select();
        const ok = document.execCommand('copy');
        helper.remove();
        showToast(
            ok ? `${label} berhasil disalin.` : `Gagal menyalin ${label.toLowerCase()}.`,
            ok ? 'success' : 'error',
        );
        return ok;
    }
}

let pendingConfirmCallback = null;

export function confirmAction({ title, message, confirmLabel = 'Ya, Hapus', onConfirm }) {
    const modal = document.getElementById('confirm-modal');
    const titleEl = document.getElementById('confirm-modal-title');
    const messageEl = document.getElementById('confirm-modal-message');
    const confirmBtn = document.getElementById('confirm-modal-ok');

    if (!modal || !titleEl || !messageEl || !confirmBtn) {
        if (window.confirm(message)) onConfirm();
        return;
    }

    titleEl.textContent = title;
    messageEl.textContent = message;
    confirmBtn.textContent = confirmLabel;
    pendingConfirmCallback = onConfirm;

    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeConfirmModal() {
    const modal = document.getElementById('confirm-modal');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    pendingConfirmCallback = null;
}

function setButtonLoading(button, isLoading, loadingText = 'Memproses...') {
    if (!button) return;
    if (isLoading) {
        button.dataset.originalHtml = button.innerHTML;
        button.disabled = true;
        button.innerHTML = `<span class="spinner"></span><span>${loadingText}</span>`;
    } else {
        button.disabled = false;
        if (button.dataset.originalHtml) {
            button.innerHTML = button.dataset.originalHtml;
        }
    }
}

function setStatusBanner(el, type, title, detail = '') {
    if (!el) return;
    const styles = {
        success: 'border-emerald-200 bg-emerald-50 text-emerald-900',
        error: 'border-rose-200 bg-rose-50 text-rose-900',
        info: 'border-cyan-200 bg-cyan-50 text-cyan-900',
        warning: 'border-amber-200 bg-amber-50 text-amber-900',
    };
    el.className = `rounded-xl border px-4 py-3 text-sm ${styles[type] || styles.info}`;
    el.innerHTML = '';

    const strong = document.createElement('p');
    strong.className = 'font-semibold';
    strong.textContent = title;
    el.appendChild(strong);

    if (detail) {
        const sub = document.createElement('p');
        sub.className = 'mt-0.5 text-xs opacity-85';
        sub.textContent = detail;
        el.appendChild(sub);
    }

    el.classList.remove('hidden');
}

function escapeHtml(value) {
    const div = document.createElement('div');
    div.textContent = value ?? '';
    return div.innerHTML;
}

document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('lab-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const toggleBtn = document.getElementById('sidebar-toggle');
    const closeBtn = document.getElementById('sidebar-close');

    const openSidebar = () => {
        sidebar?.classList.remove('-translate-x-full');
        backdrop?.classList.remove('hidden');
    };
    const closeSidebar = () => {
        sidebar?.classList.add('-translate-x-full');
        backdrop?.classList.add('hidden');
    };

    toggleBtn?.addEventListener('click', openSidebar);
    closeBtn?.addEventListener('click', closeSidebar);
    backdrop?.addEventListener('click', closeSidebar);

    document.getElementById('confirm-modal-cancel')?.addEventListener('click', closeConfirmModal);
    document.getElementById('confirm-modal-backdrop')?.addEventListener('click', closeConfirmModal);
    document.getElementById('confirm-modal-ok')?.addEventListener('click', () => {
        const cb = pendingConfirmCallback;
        closeConfirmModal();
        if (typeof cb === 'function') cb();
    });

    // Global static copy buttons
    document.querySelectorAll('[data-copy-target]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-copy-target');
            const label = btn.getAttribute('data-copy-label') || 'Hasil';
            const targetEl = document.getElementById(targetId);
            const value = targetEl ? ('value' in targetEl ? targetEl.value : targetEl.textContent.trim()) : '';
            copyText(value, label);
        });
    });

    // Educational info tabs
    document.querySelectorAll('[data-info-tabs]').forEach((group) => {
        const tabs = group.querySelectorAll('[data-info-tab]');
        const panels = group.querySelectorAll('[data-info-panel]');

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const target = tab.getAttribute('data-info-tab');
                tabs.forEach((t) => t.classList.toggle('active', t === tab));
                panels.forEach((p) => {
                    p.classList.toggle('hidden', p.getAttribute('data-info-panel') !== target);
                });
            });
        });
    });

    const cipherRoot = document.getElementById('cipher-lab-root');
    if (cipherRoot) initCipherLab(cipherRoot);

    const compareRoot = document.getElementById('compare-lab-root');
    if (compareRoot) initComparisonLab(compareRoot);
});

function initCipherLab(root) {
    const algo = root.dataset.algo;
    const encryptUrl = root.dataset.encryptUrl;
    const decryptUrl = root.dataset.decryptUrl;
    const generateUrl = root.dataset.generateUrl;

    // Mode tabs (Encrypt vs Decrypt)
    const tabEncrypt = document.getElementById('mode-tab-encrypt');
    const tabDecrypt = document.getElementById('mode-tab-decrypt');
    const panelEncrypt = document.getElementById('panel-mode-encrypt');
    const panelDecrypt = document.getElementById('panel-mode-decrypt');
    const outEmpty = document.getElementById('out-empty');
    const outEncryptCard = document.getElementById('out-encrypt-card');
    const outDecryptCard = document.getElementById('out-decrypt-card');
    const btnJumpDecrypt = document.getElementById('btn-jump-decrypt');

    // Inputs
    const plaintextInput = document.getElementById('lab-plaintext');
    const keyInput = document.getElementById('lab-key');
    const keyFormatSelect = document.getElementById('lab-key-format');
    const variantSelect = document.getElementById('lab-variant');
    const hmacToggle = document.getElementById('lab-hmac-toggle');
    const ciphertextInput = document.getElementById('lab-ciphertext');
    const hmacInput = document.getElementById('lab-hmac');

    const plaintextCounter = document.getElementById('plaintext-byte-count');
    const keyCounter = document.getElementById('key-byte-count');
    const statusBox = document.getElementById('lab-status');

    // Buttons
    const btnGenerate = document.getElementById('btn-generate-key');
    const btnEncrypt = document.getElementById('btn-encrypt');
    const btnDecrypt = document.getElementById('btn-decrypt');
    const btnClear = document.getElementById('btn-clear');
    const btnToggleKey = document.getElementById('btn-toggle-key');
    const btnCopyCipher = document.getElementById('btn-copy-cipher');
    const btnCopyDecrypted = document.getElementById('btn-copy-decrypted');
    const btnCopyHmac = document.getElementById('btn-copy-hmac');

    // Outputs
    const outCiphertext = document.getElementById('out-ciphertext');
    const outIvHex = document.getElementById('out-iv-hex');
    const outHmac = document.getElementById('out-hmac');
    const outDuration = document.getElementById('out-duration');
    const outDetails = document.getElementById('out-details');
    const outDecrypted = document.getElementById('out-decrypted');
    const outMatch = document.getElementById('out-match');
    const outDecryptDuration = document.getElementById('out-decrypt-duration');
    const outDecryptIv = document.getElementById('out-decrypt-iv');

    // Optional 3DES EDE fingerprints
    const outEdeK1 = document.getElementById('ede-k1-fp');
    const outEdeK2 = document.getElementById('ede-k2-fp');
    const outEdeK3 = document.getElementById('ede-k3-fp');
    const outEdeLabel = document.getElementById('ede-variant-label');
    const outEdeK3Note = document.getElementById('ede-k3-note');

    let lastOriginalPlaintext = null;
    let currentMode = 'encrypt';

    const switchMode = (mode) => {
        currentMode = mode;
        const isEnc = mode === 'encrypt';
        tabEncrypt?.classList.toggle('active', isEnc);
        tabDecrypt?.classList.toggle('active', !isEnc);
        panelEncrypt?.classList.toggle('hidden', !isEnc);
        panelDecrypt?.classList.toggle('hidden', isEnc);

        // Keep only the active mode's primary action button visible
        if (btnEncrypt) btnEncrypt.classList.toggle('lab-hidden', !isEnc);
        if (btnDecrypt) btnDecrypt.classList.toggle('lab-hidden', isEnc);

        // Clear transient banner on switch unless jumping with result
        if (isEnc && outEncryptCard && !outEncryptCard.classList.contains('hidden')) {
            outEmpty?.classList.add('lab-hidden');
            outDecryptCard?.classList.add('hidden');
        } else if (!isEnc && outDecryptCard && !outDecryptCard.classList.contains('hidden')) {
            outEmpty?.classList.add('lab-hidden');
            outEncryptCard?.classList.add('hidden');
        } else if (!isEnc) {
            outEncryptCard?.classList.add('hidden');
            outDecryptCard?.classList.add('hidden');
            outEmpty?.classList.remove('lab-hidden');
        } else {
            outDecryptCard?.classList.add('hidden');
            outEncryptCard?.classList.add('hidden');
            outEmpty?.classList.remove('lab-hidden');
        }
    };

    tabEncrypt?.addEventListener('click', () => switchMode('encrypt'));
    tabDecrypt?.addEventListener('click', () => switchMode('decrypt'));

    btnJumpDecrypt?.addEventListener('click', () => {
        switchMode('decrypt');
        statusBox?.classList.add('hidden');
        ciphertextInput?.focus();
        showToast('Ciphertext & kunci sudah siap. Klik Dekripsi Sekarang.', 'info');
    });

    const getExpectedKeyBytes = () => {
        if (algo === 'aes-128') return 16;
        if (algo === 'des') return 8;
        if (algo === '3des') return variantSelect?.value === '2-key' ? 16 : 24;
        return 16;
    };

    const updateKeyHint = () => {
        if (!keyCounter) return;
        const expected = getExpectedKeyBytes();
        const format = keyFormatSelect?.value || 'text';
        const val = keyInput?.value || '';

        if (format === 'hex') {
            const clean = val.replace(/\s+/g, '');
            const expectedHex = expected * 2;
            const valid = /^[0-9a-fA-F]+$/.test(clean) && clean.length === expectedHex;
            keyCounter.textContent = `${clean.length}/${expectedHex} hex`;
            keyCounter.className = `text-xs font-mono font-medium ${valid ? 'text-emerald-600' : 'text-slate-400'}`;
        } else {
            const bytes = utf8ByteLength(val);
            const valid = bytes === expected;
            keyCounter.textContent = `${bytes}/${expected} byte`;
            keyCounter.className = `text-xs font-mono font-medium ${valid ? 'text-emerald-600' : 'text-slate-400'}`;
        }

        if (outEdeLabel && variantSelect) {
            const is2Key = variantSelect.value === '2-key';
            outEdeLabel.textContent = is2Key ? '2-Key (K3 = K1, 112-bit)' : '3-Key (168-bit teoritis)';
            if (outEdeK3Note) {
                outEdeK3Note.textContent = is2Key ? 'K3 = K1 (otomatis)' : 'K3 independen';
            }
        }
    };

    const updatePlaintextCount = () => {
        if (!plaintextCounter || !plaintextInput) return;
        const bytes = utf8ByteLength(plaintextInput.value || '');
        plaintextCounter.textContent = `${bytes} byte`;
    };

    plaintextInput?.addEventListener('input', updatePlaintextCount);
    keyInput?.addEventListener('input', updateKeyHint);
    keyFormatSelect?.addEventListener('change', updateKeyHint);
    variantSelect?.addEventListener('change', () => {
        updateKeyHint();
        showToast(
            `Varian diubah ke ${variantSelect.value === '2-key' ? '2-Key (16 byte)' : '3-Key (24 byte)'}.`,
            'info',
        );
    });

    btnToggleKey?.addEventListener('click', () => {
        if (!keyInput) return;
        const hidden = keyInput.type === 'password';
        keyInput.type = hidden ? 'text' : 'password';
        btnToggleKey.textContent = hidden ? 'Sembunyi' : 'Lihat';
    });

    btnGenerate?.addEventListener('click', async () => {
        setButtonLoading(btnGenerate, true, 'Membuat...');
        try {
            const payload = { format: keyFormatSelect?.value || 'text' };
            if (variantSelect) payload.variant = variantSelect.value;

            const res = await apiPost(generateUrl, payload);
            if (keyInput) {
                keyInput.value = res.data.key;
                keyInput.type = 'text';
                if (btnToggleKey) btnToggleKey.textContent = 'Sembunyi';
            }
            updateKeyHint();
            showToast('Kunci acak berhasil dibuat.', 'success');
        } catch (err) {
            showToast(err.message, 'error');
        } finally {
            setButtonLoading(btnGenerate, false);
        }
    });

    btnEncrypt?.addEventListener('click', async () => {
        setButtonLoading(btnEncrypt, true, 'Mengenkripsi...');
        try {
            const plaintext = plaintextInput?.value ?? '';
            const payload = {
                plaintext,
                key: keyInput?.value ?? '',
                key_format: keyFormatSelect?.value || 'text',
                with_hmac: hmacToggle ? hmacToggle.checked : true,
            };
            if (variantSelect) payload.variant = variantSelect.value;

            const res = await apiPost(encryptUrl, payload);
            const d = res.data;

            lastOriginalPlaintext = plaintext;
            if (ciphertextInput) ciphertextInput.value = d.ciphertext_base64;
            if (hmacInput) hmacInput.value = d.hmac_sha256 || '';

            if (outCiphertext) outCiphertext.textContent = d.ciphertext_base64;
            if (outIvHex) outIvHex.textContent = d.iv_hex;
            if (outHmac) outHmac.textContent = d.hmac_sha256 || 'Nonaktif';
            if (outDuration) outDuration.textContent = `${d.duration_ms.toFixed(4)} ms`;
            if (outDetails) {
                outDetails.textContent = `${d.library} • Blok ${d.block_size_bits}-bit • PKCS7 (+${d.padding_bytes}B)`;
            }

            if (d.subkey_fingerprints) {
                if (outEdeK1) outEdeK1.textContent = `ID: ${d.subkey_fingerprints.k1}`;
                if (outEdeK2) outEdeK2.textContent = `ID: ${d.subkey_fingerprints.k2}`;
                if (outEdeK3) outEdeK3.textContent = `ID: ${d.subkey_fingerprints.k3}`;
            }

            outEmpty?.classList.add('lab-hidden');
            outDecryptCard?.classList.add('hidden');
            outEncryptCard?.classList.remove('hidden');

            setStatusBanner(statusBox, 'success', 'Enkripsi berhasil', 'IV acak baru sudah digabungkan ke hasil Base64.');
            showToast('Enkripsi berhasil!', 'success');
        } catch (err) {
            setStatusBanner(statusBox, 'error', 'Enkripsi gagal', err.message);
            showToast(err.message, 'error');
        } finally {
            setButtonLoading(btnEncrypt, false);
        }
    });

    btnDecrypt?.addEventListener('click', async () => {
        setButtonLoading(btnDecrypt, true, 'Mendekripsi...');
        try {
            const ciphertext = ciphertextInput?.value?.trim() || '';
            const payload = {
                ciphertext,
                key: keyInput?.value ?? '',
                key_format: keyFormatSelect?.value || 'text',
                hmac: hmacInput?.value?.trim() || null,
            };
            if (variantSelect) payload.variant = variantSelect.value;

            const res = await apiPost(decryptUrl, payload);
            const d = res.data;

            if (outDecrypted) outDecrypted.textContent = d.plaintext;
            if (outDecryptIv) outDecryptIv.textContent = d.iv_hex;
            if (outDecryptDuration) outDecryptDuration.textContent = `${d.duration_ms.toFixed(4)} ms`;

            const compareTarget = lastOriginalPlaintext ?? (plaintextInput?.value || null);
            if (outMatch) {
                if (compareTarget !== null && compareTarget !== '') {
                    const isIdentical = d.plaintext === compareTarget;
                    outMatch.innerHTML = isIdentical
                        ? '<span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">Cocok dengan pesan awal</span>'
                        : '<span class="inline-flex items-center rounded-full border border-rose-200 bg-rose-50 px-2.5 py-0.5 text-xs font-semibold text-rose-700">Berbeda dari pesan awal</span>';
                } else {
                    outMatch.innerHTML = '<span class="text-xs text-slate-500">Selesai</span>';
                }
            }

            outEmpty?.classList.add('lab-hidden');
            outEncryptCard?.classList.add('hidden');
            outDecryptCard?.classList.remove('hidden');

            const hmacDetail =
                d.hmac_verified === true ? 'Integritas HMAC-SHA256 valid.' : 'Tanpa verifikasi HMAC.';
            setStatusBanner(statusBox, 'success', 'Dekripsi berhasil', hmacDetail);
            showToast('Dekripsi berhasil!', 'success');
        } catch (err) {
            setStatusBanner(statusBox, 'error', 'Dekripsi gagal', err.message);
            showToast(err.message, 'error');
        } finally {
            setButtonLoading(btnDecrypt, false);
        }
    });

    btnCopyCipher?.addEventListener('click', () => {
        copyText((outCiphertext?.textContent || ciphertextInput?.value || '').trim(), 'Ciphertext');
    });

    btnCopyDecrypted?.addEventListener('click', () => {
        copyText((outDecrypted?.textContent || '').trim(), 'Hasil dekripsi');
    });

    btnCopyHmac?.addEventListener('click', () => {
        copyText((outHmac?.textContent || hmacInput?.value || '').trim(), 'Tag HMAC');
    });

    btnClear?.addEventListener('click', () => {
        confirmAction({
            title: 'Bersihkan simulasi?',
            message: 'Semua input dan hasil pada halaman ini akan dikosongkan.',
            confirmLabel: 'Bersihkan',
            onConfirm: () => {
                if (plaintextInput) plaintextInput.value = '';
                if (keyInput) keyInput.value = '';
                if (ciphertextInput) ciphertextInput.value = '';
                if (hmacInput) hmacInput.value = '';
                if (outCiphertext) outCiphertext.textContent = '—';
                if (outIvHex) outIvHex.textContent = '—';
                if (outHmac) outHmac.textContent = '—';
                if (outDecrypted) outDecrypted.textContent = '—';
                if (outDuration) outDuration.textContent = '—';
                if (outDetails) outDetails.textContent = '—';
                if (outMatch) outMatch.textContent = '';
                if (outEdeK1) outEdeK1.textContent = '8 byte';
                if (outEdeK2) outEdeK2.textContent = '8 byte';
                if (outEdeK3) outEdeK3.textContent = '8 byte';
                lastOriginalPlaintext = null;
                statusBox?.classList.add('hidden');
                outEncryptCard?.classList.add('hidden');
                outDecryptCard?.classList.add('hidden');
                outEmpty?.classList.remove('lab-hidden');
                updatePlaintextCount();
                updateKeyHint();
                switchMode('encrypt');
                showToast('Simulasi dibersihkan.', 'info');
            },
        });
    });

    root.querySelectorAll('[data-sample-text]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!plaintextInput) return;
            plaintextInput.value = btn.getAttribute('data-sample-text') || '';
            updatePlaintextCount();
            if (currentMode !== 'encrypt') switchMode('encrypt');
        });
    });

    updatePlaintextCount();
    updateKeyHint();
}

function initComparisonLab(root) {
    const compareUrl = root.dataset.compareUrl;
    const form = document.getElementById('compare-form');
    const plaintextInput = document.getElementById('compare-plaintext');
    const iterationsInput = document.getElementById('compare-iterations');
    const btnRun = document.getElementById('btn-run-compare');
    const btnClear = document.getElementById('btn-clear-compare');
    const statusBox = document.getElementById('compare-status');
    const resultsWrap = document.getElementById('compare-results-wrap');
    const tbody = document.getElementById('compare-results-body');
    const envBox = document.getElementById('compare-env-info');
    const fastestBadge = document.getElementById('compare-fastest-badge');
    const sizeInfo = document.getElementById('compare-size-info');
    const byteCounter = document.getElementById('compare-byte-count');

    let timingChart = null;
    let sizeChart = null;

    const updateCount = () => {
        if (!byteCounter || !plaintextInput) return;
        byteCounter.textContent = `${utf8ByteLength(plaintextInput.value || '')} byte`;
    };
    plaintextInput?.addEventListener('input', updateCount);
    updateCount();

    root.querySelectorAll('[data-sample-compare]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!plaintextInput) return;
            plaintextInput.value = btn.getAttribute('data-sample-compare') || '';
            updateCount();
        });
    });

    btnClear?.addEventListener('click', () => {
        confirmAction({
            title: 'Bersihkan hasil?',
            message: 'Input teks dan hasil perbandingan akan dikosongkan.',
            confirmLabel: 'Bersihkan',
            onConfirm: () => {
                if (plaintextInput) plaintextInput.value = '';
                resultsWrap?.classList.add('hidden');
                statusBox?.classList.add('hidden');
                updateCount();
                showToast('Data dibersihkan.', 'info');
            },
        });
    });

    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        setButtonLoading(btnRun, true, 'Menguji...');

        try {
            const res = await apiPost(compareUrl, {
                plaintext: plaintextInput?.value ?? '',
                iterations: Number(iterationsInput?.value || 10),
            });

            const d = res.data;
            resultsWrap?.classList.remove('hidden');

            if (fastestBadge) {
                fastestBadge.textContent = `Tercepat: ${d.fastest_algorithm}`;
            }
            if (sizeInfo) {
                sizeInfo.textContent = `${d.plaintext_bytes} byte • ${d.iterations} iterasi`;
            }

            if (tbody) {
                tbody.innerHTML = d.results
                    .map((row) => {
                        const secClass =
                            row.security_level === 'high'
                                ? 'border-emerald-200 bg-emerald-50 text-emerald-700'
                                : row.security_level === 'medium'
                                  ? 'border-amber-200 bg-amber-50 text-amber-700'
                                  : 'border-rose-200 bg-rose-50 text-rose-700';

                        return `
                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                            <td class="px-5 py-4 align-top">
                                <div class="font-semibold text-slate-900">${escapeHtml(row.name)}</div>
                                <div class="text-xs text-slate-500">${escapeHtml(row.engine)} • Blok ${row.block_size_bits}-bit</div>
                            </td>
                            <td class="px-5 py-4 align-top">
                                <span class="inline-flex rounded-full border px-2.5 py-0.5 text-[11px] font-semibold ${secClass}">
                                    ${escapeHtml(row.security_status)}
                                </span>
                            </td>
                            <td class="px-5 py-4 align-top font-mono text-xs text-slate-700 max-w-[260px]">
                                <div class="line-clamp-2 break-all">${escapeHtml(row.ciphertext_base64)}</div>
                                <div class="mt-1 text-[11px] text-slate-400">${row.payload_bytes} B</div>
                            </td>
                            <td class="px-5 py-4 align-top font-mono text-xs whitespace-nowrap">
                                <div class="text-cyan-700 font-semibold">Enc ${row.avg_encrypt_us.toFixed(2)} µs</div>
                                <div class="text-slate-500">Dec ${row.avg_decrypt_us.toFixed(2)} µs</div>
                            </td>
                            <td class="px-5 py-4 align-top text-center">
                                ${
                                    row.decrypted_match
                                        ? '<span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">Cocok</span>'
                                        : '<span class="inline-flex rounded-full border border-rose-200 bg-rose-50 px-2.5 py-0.5 text-xs font-semibold text-rose-700">Gagal</span>'
                                }
                            </td>
                        </tr>`;
                    })
                    .join('');
            }

            if (envBox && d.environment) {
                envBox.textContent = `PHP ${d.environment.php_version} • ${d.environment.openssl_version} • ${d.environment.timer}. ${d.environment.note}`;
            }

            renderComparisonCharts(d.results);
            setStatusBanner(statusBox, 'success', 'Pengujian selesai', 'Semua angka diukur langsung dari perangkat saat ini.');
            resultsWrap?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } catch (err) {
            setStatusBanner(statusBox, 'error', 'Pengujian gagal', err.message);
            showToast(err.message, 'error');
        } finally {
            setButtonLoading(btnRun, false);
        }
    });

    function renderComparisonCharts(results) {
        const labels = results.map((r) => r.name);
        const encData = results.map((r) => r.avg_encrypt_us);
        const decData = results.map((r) => r.avg_decrypt_us);
        const sizeData = results.map((r) => r.payload_bytes);

        const timingCanvas = document.getElementById('compare-timing-chart');
        if (timingCanvas) {
            if (timingChart) timingChart.destroy();
            timingChart = new Chart(timingCanvas, {
                type: 'bar',
                data: {
                    labels,
                    datasets: [
                        {
                            label: 'Enkripsi (µs)',
                            data: encData,
                            backgroundColor: '#0891b2',
                            borderRadius: 6,
                        },
                        {
                            label: 'Dekripsi (µs)',
                            data: decData,
                            backgroundColor: '#bae6fd',
                            borderColor: '#0284c7',
                            borderWidth: 1,
                            borderRadius: 6,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { labels: { color: '#334155', font: { size: 12 } } },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => `${ctx.dataset.label}: ${ctx.parsed.y.toFixed(2)} µs`,
                            },
                        },
                    },
                    scales: {
                        x: { ticks: { color: '#334155' }, grid: { display: false } },
                        y: {
                            beginAtZero: true,
                            ticks: { color: '#64748b' },
                            grid: { color: '#e2e8f0' },
                            title: { display: true, text: 'Mikrodetik (µs)', color: '#64748b' },
                        },
                    },
                },
            });
        }

        const sizeCanvas = document.getElementById('compare-size-chart');
        if (sizeCanvas) {
            if (sizeChart) sizeChart.destroy();
            sizeChart = new Chart(sizeCanvas, {
                type: 'bar',
                data: {
                    labels,
                    datasets: [
                        {
                            label: 'Ukuran Hasil (Byte)',
                            data: sizeData,
                            backgroundColor: ['#059669', '#e11d48', '#d97706', '#f59e0b'],
                            borderRadius: 6,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                    },
                    scales: {
                        x: { ticks: { color: '#334155' }, grid: { display: false } },
                        y: {
                            beginAtZero: true,
                            ticks: { color: '#64748b', precision: 0 },
                            grid: { color: '#e2e8f0' },
                            title: { display: true, text: 'Byte', color: '#64748b' },
                        },
                    },
                },
            });
        }
    }
}
