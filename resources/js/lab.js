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
        success: 'border-emerald-400/40 bg-emerald-950/95 text-emerald-100',
        error: 'border-rose-400/40 bg-rose-950/95 text-rose-100',
        info: 'border-cyan-400/40 bg-slate-900/95 text-cyan-100',
        warning: 'border-amber-400/40 bg-amber-950/95 text-amber-100',
    };

    const el = document.createElement('div');
    el.className = `pointer-events-auto flex items-start gap-2.5 rounded-xl border px-4 py-3 text-sm shadow-2xl backdrop-blur-md transition-all duration-300 translate-y-2 opacity-0 ${palette[type] || palette.info}`;
    el.setAttribute('role', 'status');

    const dot = document.createElement('span');
    dot.className =
        'mt-1.5 h-2 w-2 shrink-0 rounded-full ' +
        (type === 'success'
            ? 'bg-emerald-400'
            : type === 'error'
              ? 'bg-rose-400'
              : type === 'warning'
                ? 'bg-amber-400'
                : 'bg-cyan-400');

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
    }, 3600);
}

export async function copyText(text, label = 'Teks') {
    if (!text) {
        showToast(`Tidak ada ${label.toLowerCase()} untuk disalin.`, 'warning');
        return false;
    }

    try {
        await navigator.clipboard.writeText(text);
        showToast(`${label} berhasil disalin ke clipboard.`, 'success');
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
        success: 'border-emerald-500/35 bg-emerald-500/10 text-emerald-200',
        error: 'border-rose-500/35 bg-rose-500/10 text-rose-200',
        info: 'border-cyan-500/30 bg-cyan-500/10 text-cyan-100',
        warning: 'border-amber-500/35 bg-amber-500/10 text-amber-100',
    };
    el.className = `rounded-xl border px-4 py-3 text-sm ${styles[type] || styles.info}`;
    el.innerHTML = '';

    const strong = document.createElement('p');
    strong.className = 'font-semibold';
    strong.textContent = title;
    el.appendChild(strong);

    if (detail) {
        const sub = document.createElement('p');
        sub.className = 'mt-0.5 text-xs opacity-90';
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

// Sidebar & global modal setup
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

    // Initialize interactive modules if present on page
    const cipherRoot = document.getElementById('cipher-lab-root');
    if (cipherRoot) {
        initCipherLab(cipherRoot);
    }

    const compareRoot = document.getElementById('compare-lab-root');
    if (compareRoot) {
        initComparisonLab(compareRoot);
    }
});

function initCipherLab(root) {
    const algo = root.dataset.algo;
    const encryptUrl = root.dataset.encryptUrl;
    const decryptUrl = root.dataset.decryptUrl;
    const generateUrl = root.dataset.generateUrl;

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

    const btnGenerate = document.getElementById('btn-generate-key');
    const btnEncrypt = document.getElementById('btn-encrypt');
    const btnDecrypt = document.getElementById('btn-decrypt');
    const btnClear = document.getElementById('btn-clear');
    const btnToggleKey = document.getElementById('btn-toggle-key');
    const btnCopyCipher = document.getElementById('btn-copy-cipher');
    const btnCopyDecrypted = document.getElementById('btn-copy-decrypted');
    const btnCopyHmac = document.getElementById('btn-copy-hmac');

    const outPlaintext = document.getElementById('out-plaintext');
    const outCiphertext = document.getElementById('out-ciphertext');
    const outIvHex = document.getElementById('out-iv-hex');
    const outHmac = document.getElementById('out-hmac');
    const outDecrypted = document.getElementById('out-decrypted');
    const outMatch = document.getElementById('out-match');
    const outDuration = document.getElementById('out-duration');
    const outDetails = document.getElementById('out-details');
    const outEdeK1 = document.getElementById('ede-k1-fp');
    const outEdeK2 = document.getElementById('ede-k2-fp');
    const outEdeK3 = document.getElementById('ede-k3-fp');
    const outEdeLabel = document.getElementById('ede-variant-label');
    const outEdeK3Note = document.getElementById('ede-k3-note');

    let lastOriginalPlaintext = null;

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
            keyCounter.textContent = `${clean.length}/${expectedHex} hex (${expected} byte)`;
            keyCounter.className = `text-xs font-mono ${valid ? 'text-emerald-400' : 'text-amber-300'}`;
        } else {
            const bytes = utf8ByteLength(val);
            const valid = bytes === expected;
            keyCounter.textContent = `${bytes}/${expected} byte`;
            keyCounter.className = `text-xs font-mono ${valid ? 'text-emerald-400' : 'text-amber-300'}`;
        }

        if (outEdeLabel && variantSelect) {
            const is2Key = variantSelect.value === '2-key';
            outEdeLabel.textContent = is2Key ? '2-Key 3DES (K3 = K1, 112-bit)' : '3-Key 3DES (K1 ≠ K2 ≠ K3, 168-bit teoritis)';
            if (outEdeK3Note) {
                outEdeK3Note.textContent = is2Key ? 'K3 = K1 (otomatis)' : 'K3 independen (8 byte terakhir)';
            }
        }
    };

    const updatePlaintextCount = () => {
        if (!plaintextCounter || !plaintextInput) return;
        const val = plaintextInput.value || '';
        plaintextCounter.textContent = `${val.length} karakter • ${utf8ByteLength(val)} byte`;
    };

    plaintextInput?.addEventListener('input', updatePlaintextCount);
    keyInput?.addEventListener('input', updateKeyHint);
    keyFormatSelect?.addEventListener('change', updateKeyHint);
    variantSelect?.addEventListener('change', () => {
        updateKeyHint();
        showToast(
            `Varian diubah ke ${variantSelect.value === '2-key' ? '2-Key (16 byte / 112-bit)' : '3-Key (24 byte / 168-bit)'}. Klik Generate Key jika panjang kunci berbeda.`,
            'info',
        );
    });

    btnToggleKey?.addEventListener('click', () => {
        if (!keyInput) return;
        const hidden = keyInput.type === 'password';
        keyInput.type = hidden ? 'text' : 'password';
        btnToggleKey.textContent = hidden ? 'Sembunyikan' : 'Tampilkan';
    });

    btnGenerate?.addEventListener('click', async () => {
        setButtonLoading(btnGenerate, true, 'Generating...');
        try {
            const payload = { format: keyFormatSelect?.value || 'text' };
            if (variantSelect) payload.variant = variantSelect.value;

            const res = await apiPost(generateUrl, payload);
            if (keyInput) {
                keyInput.value = res.data.key;
                keyInput.type = 'text';
                if (btnToggleKey) btnToggleKey.textContent = 'Sembunyikan';
            }
            updateKeyHint();
            showToast('Secret key acak (CSPRNG) berhasil dibuat.', 'success');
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

            if (outPlaintext) outPlaintext.textContent = plaintext;
            if (outCiphertext) outCiphertext.textContent = d.ciphertext_base64;
            if (outIvHex) outIvHex.textContent = d.iv_hex;
            if (outHmac) outHmac.textContent = d.hmac_sha256 || 'Nonaktif (CBC saja — tanpa autentikasi integritas)';
            if (outDuration) outDuration.textContent = `${d.duration_ms.toFixed(4)} ms (${d.duration_us.toFixed(2)} µs)`;
            if (outDetails) {
                outDetails.textContent = `${d.library} • Blok ${d.block_size_bits}-bit • Padding PKCS7 (+${d.padding_bytes}B) • Total ${d.payload_bytes}B`;
            }
            if (outMatch) {
                outMatch.innerHTML = '<span class="text-cyan-300">Menunggu proses dekripsi...</span>';
            }
            if (outDecrypted) {
                outDecrypted.textContent = 'Klik tombol Decrypt untuk memverifikasi hasil dekripsi.';
            }

            if (d.subkey_fingerprints) {
                if (outEdeK1) outEdeK1.textContent = `ID: ${d.subkey_fingerprints.k1}`;
                if (outEdeK2) outEdeK2.textContent = `ID: ${d.subkey_fingerprints.k2}`;
                if (outEdeK3) outEdeK3.textContent = `ID: ${d.subkey_fingerprints.k3}`;
            }

            setStatusBanner(
                statusBox,
                'success',
                res.message,
                `IV acak baru dibangkitkan (${d.iv_hex.slice(0, 16)}...) • Fingerprint kunci: ${d.key_fingerprint}`,
            );
            showToast('Enkripsi berhasil! IV acak unik disertakan dalam Base64.', 'success');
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
            const ciphertext = ciphertextInput?.value?.trim() || outCiphertext?.textContent?.trim() || '';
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
            if (outIvHex) outIvHex.textContent = d.iv_hex;
            if (outDuration) outDuration.textContent = `${d.duration_ms.toFixed(4)} ms (${d.duration_us.toFixed(2)} µs)`;

            const compareTarget = lastOriginalPlaintext ?? (plaintextInput?.value || null);
            let matchNote = '';
            if (outMatch) {
                if (compareTarget !== null && compareTarget !== '') {
                    const isIdentical = d.plaintext === compareTarget;
                    outMatch.innerHTML = isIdentical
                        ? '<span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-400/40 bg-emerald-500/15 px-2.5 py-0.5 text-xs font-semibold text-emerald-300">Identik dengan Plaintext Awal</span>'
                        : '<span class="inline-flex items-center gap-1.5 rounded-full border border-rose-400/40 bg-rose-500/15 px-2.5 py-0.5 text-xs font-semibold text-rose-300">Berbeda dari Plaintext Awal</span>';
                    matchNote = isIdentical ? 'Kecocokan plaintext: IDENTIK.' : 'Kecocokan plaintext: TIDAK COCOK.';
                } else {
                    outMatch.innerHTML = '<span class="text-slate-300 text-xs">Dekripsi selesai (tidak ada plaintext pembanding).</span>';
                }
            }

            const hmacStatus =
                d.hmac_verified === true
                    ? 'Integritas HMAC-SHA256: VALID.'
                    : 'Mode tanpa HMAC (hanya kerahasiaan CBC).';

            setStatusBanner(statusBox, 'success', res.message, `${hmacStatus} ${matchNote}`.trim());
            showToast('Dekripsi berhasil diproses.', 'success');
        } catch (err) {
            setStatusBanner(statusBox, 'error', 'Dekripsi gagal', err.message);
            if (outMatch) {
                outMatch.innerHTML = '<span class="inline-flex items-center gap-1.5 rounded-full border border-rose-400/40 bg-rose-500/15 px-2.5 py-0.5 text-xs font-semibold text-rose-300">Gagal Dekripsi</span>';
            }
            showToast(err.message, 'error');
        } finally {
            setButtonLoading(btnDecrypt, false);
        }
    });

    btnCopyCipher?.addEventListener('click', () => {
        const value = ciphertextInput?.value || outCiphertext?.textContent || '';
        copyText(value.trim(), 'Ciphertext Base64');
    });

    btnCopyDecrypted?.addEventListener('click', () => {
        copyText(outDecrypted?.textContent?.trim() || '', 'Hasil dekripsi');
    });

    btnCopyHmac?.addEventListener('click', () => {
        const value = hmacInput?.value || outHmac?.textContent || '';
        copyText(value.trim(), 'HMAC-SHA256');
    });

    btnClear?.addEventListener('click', () => {
        confirmAction({
            title: 'Hapus seluruh input & hasil?',
            message: 'Plaintext, secret key, ciphertext, IV, dan hasil simulasi pada halaman ini akan dikosongkan.',
            confirmLabel: 'Ya, Bersihkan',
            onConfirm: () => {
                if (plaintextInput) plaintextInput.value = '';
                if (keyInput) keyInput.value = '';
                if (ciphertextInput) ciphertextInput.value = '';
                if (hmacInput) hmacInput.value = '';
                if (outPlaintext) outPlaintext.textContent = '—';
                if (outCiphertext) outCiphertext.textContent = '—';
                if (outIvHex) outIvHex.textContent = '—';
                if (outHmac) outHmac.textContent = '—';
                if (outDecrypted) outDecrypted.textContent = '—';
                if (outMatch) outMatch.textContent = '—';
                if (outDuration) outDuration.textContent = '—';
                if (outDetails) outDetails.textContent = '—';
                if (outEdeK1) outEdeK1.textContent = '8 byte';
                if (outEdeK2) outEdeK2.textContent = '8 byte';
                if (outEdeK3) outEdeK3.textContent = '8 byte';
                lastOriginalPlaintext = null;
                statusBox?.classList.add('hidden');
                updatePlaintextCount();
                updateKeyHint();
                showToast('Input dan hasil simulasi telah dibersihkan.', 'info');
            },
        });
    });

    // Preset sample text buttons (helpful for demos & journal reproduction)
    root.querySelectorAll('[data-sample-text]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!plaintextInput) return;
            plaintextInput.value = btn.getAttribute('data-sample-text') || '';
            updatePlaintextCount();
            showToast('Contoh teks dimuat ke input plaintext.', 'info');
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
        const val = plaintextInput.value || '';
        byteCounter.textContent = `${val.length} karakter • ${utf8ByteLength(val)} byte`;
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
            title: 'Bersihkan pengujian perbandingan?',
            message: 'Input plaintext dan hasil pengukuran aktual saat ini akan dihapus.',
            confirmLabel: 'Ya, Bersihkan',
            onConfirm: () => {
                if (plaintextInput) plaintextInput.value = '';
                resultsWrap?.classList.add('hidden');
                statusBox?.classList.add('hidden');
                updateCount();
                showToast('Data pengujian telah dibersihkan.', 'info');
            },
        });
    });

    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        setButtonLoading(btnRun, true, 'Menguji 4 Konfigurasi...');

        try {
            const res = await apiPost(compareUrl, {
                plaintext: plaintextInput?.value ?? '',
                iterations: Number(iterationsInput?.value || 10),
            });

            const d = res.data;
            resultsWrap?.classList.remove('hidden');

            if (fastestBadge) {
                fastestBadge.textContent = `Tercepat pada pengujian ini: ${d.fastest_algorithm}`;
            }
            if (sizeInfo) {
                sizeInfo.textContent = `Input: ${d.plaintext_bytes} byte (${d.plaintext_chars} karakter) • ${d.iterations} iterasi/algoritma`;
            }

            if (tbody) {
                tbody.innerHTML = d.results
                    .map((row) => {
                        const secClass =
                            row.security_level === 'high'
                                ? 'border-emerald-400/35 bg-emerald-500/15 text-emerald-300'
                                : row.security_level === 'medium'
                                  ? 'border-amber-400/35 bg-amber-500/15 text-amber-300'
                                  : 'border-rose-400/35 bg-rose-500/15 text-rose-300';

                        return `
                        <tr class="border-b border-slate-800/80 hover:bg-cyan-500/5 transition-colors">
                            <td class="px-4 py-3.5 align-top">
                                <div class="font-semibold text-white">${escapeHtml(row.name)}</div>
                                <div class="text-xs text-slate-400">${escapeHtml(row.variant_label)} • ${escapeHtml(row.engine)}</div>
                            </td>
                            <td class="px-4 py-3.5 align-top text-xs text-slate-300 whitespace-nowrap">
                                <div>Blok: <span class="font-mono text-white">${row.block_size_bits}-bit</span></div>
                                <div>Putaran: <span class="font-mono text-white">${row.rounds}</span></div>
                            </td>
                            <td class="px-4 py-3.5 align-top">
                                <span class="inline-flex rounded-full border px-2.5 py-0.5 text-[11px] font-medium ${secClass}">
                                    ${escapeHtml(row.security_status)}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 align-top font-mono text-xs text-cyan-200 max-w-[260px]">
                                <div class="line-clamp-2 break-all">${escapeHtml(row.ciphertext_base64)}</div>
                                <div class="mt-1 text-[11px] text-slate-400">${row.payload_bytes} B raw (+${row.overhead_bytes} B IV/pad) • ${row.base64_chars} Base64</div>
                            </td>
                            <td class="px-4 py-3.5 align-top font-mono text-xs whitespace-nowrap">
                                <div class="text-emerald-300">Enc: ${row.avg_encrypt_us.toFixed(2)} µs</div>
                                <div class="text-sky-300">Dec: ${row.avg_decrypt_us.toFixed(2)} µs</div>
                                <div class="text-slate-400">Tot: ${row.avg_total_ms.toFixed(4)} ms</div>
                            </td>
                            <td class="px-4 py-3.5 align-top text-center">
                                ${
                                    row.decrypted_match
                                        ? '<span class="inline-flex items-center gap-1 rounded-full border border-emerald-400/35 bg-emerald-500/15 px-2.5 py-1 text-xs font-semibold text-emerald-300">Identik</span>'
                                        : '<span class="inline-flex items-center gap-1 rounded-full border border-rose-400/35 bg-rose-500/15 px-2.5 py-1 text-xs font-semibold text-rose-300">Gagal</span>'
                                }
                            </td>
                        </tr>`;
                    })
                    .join('');
            }

            if (envBox && d.environment) {
                envBox.textContent = `Lingkungan Uji Aktual — PHP ${d.environment.php_version} | ${d.environment.openssl_version} | OS: ${d.environment.os} | Timer: ${d.environment.timer}. Catatan: ${d.environment.note}`;
            }

            renderComparisonCharts(d.results);
            setStatusBanner(
                statusBox,
                'success',
                'Pengukuran aktual selesai!',
                `Seluruh algoritma berhasil dienkripsi dan didekripsi pada kondisi input & perangkat yang sama (${d.iterations} iterasi).`,
            );
            showToast('Perbandingan aktual berhasil dijalankan.', 'success');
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
                            label: 'Rata-rata Enkripsi (µs)',
                            data: encData,
                            backgroundColor: 'rgba(34, 211, 238, 0.8)',
                            borderColor: '#22d3ee',
                            borderWidth: 1,
                            borderRadius: 6,
                        },
                        {
                            label: 'Rata-rata Dekripsi (µs)',
                            data: decData,
                            backgroundColor: 'rgba(56, 189, 248, 0.45)',
                            borderColor: '#38bdf8',
                            borderWidth: 1,
                            borderRadius: 6,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: { color: '#cbd5e1', font: { size: 12 } },
                        },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => `${ctx.dataset.label}: ${ctx.parsed.y.toFixed(2)} µs`,
                            },
                        },
                    },
                    scales: {
                        x: {
                            ticks: { color: '#cbd5e1' },
                            grid: { color: 'rgba(148,163,184,0.08)' },
                        },
                        y: {
                            beginAtZero: true,
                            ticks: { color: '#94a3b8' },
                            grid: { color: 'rgba(148,163,184,0.1)' },
                            title: { display: true, text: 'Mikrodetik (µs) — lebih kecil lebih cepat', color: '#94a3b8' },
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
                            label: 'Ukuran Payload IV + Ciphertext (Byte)',
                            data: sizeData,
                            backgroundColor: [
                                'rgba(16, 185, 129, 0.78)',
                                'rgba(244, 63, 94, 0.78)',
                                'rgba(245, 158, 11, 0.78)',
                                'rgba(234, 179, 8, 0.78)',
                            ],
                            borderRadius: 6,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: { color: '#cbd5e1', font: { size: 12 } },
                        },
                    },
                    scales: {
                        x: {
                            ticks: { color: '#cbd5e1' },
                            grid: { color: 'rgba(148,163,184,0.08)' },
                        },
                        y: {
                            beginAtZero: true,
                            ticks: { color: '#94a3b8', precision: 0 },
                            grid: { color: 'rgba(148,163,184,0.1)' },
                            title: { display: true, text: 'Byte', color: '#94a3b8' },
                        },
                    },
                },
            });
        }
    }
}
