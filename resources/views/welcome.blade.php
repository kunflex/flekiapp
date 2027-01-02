<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#2563eb">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Customer KYC — PWA</title>
    <link rel="manifest" href="manifest.json">

    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --bg: #f1f5f9;
            --card: #ffffff;
            --text: #0f172a;
            --muted: #64748b;
            --border: #cbd5e1;
            --danger: #dc2626;
            --success: #16a34a;
            --warning: #d97706;
            --radius: 12px;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
            padding: 1.5rem 1rem 4rem;
        }

        .container { max-width: 720px; margin: 0 auto; }

        header { text-align: center; margin-bottom: 1.5rem; }
        header h1 { font-size: 1.75rem; margin: 0 0 0.25rem; }
        header p { color: var(--muted); margin: 0; }

        .conn-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.3rem 0.75rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-top: 0.75rem;
        }
        .conn-pill .dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: currentColor;
        }
        .conn-pill.online { background: #dcfce7; color: #166534; }
        .conn-pill.offline { background: #fee2e2; color: #991b1b; }

        form {
            background: var(--card);
            border-radius: var(--radius);
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
            padding: 1.75rem;
        }

        fieldset { border: none; padding: 0; margin: 0 0 1.75rem; }

        legend {
            font-weight: 600;
            font-size: 1.05rem;
            color: var(--primary);
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid var(--border);
            width: 100%;
        }

        .grid { display: grid; gap: 1rem; grid-template-columns: 1fr; }

        @media (min-width: 600px) {
            .grid.two-col { grid-template-columns: 1fr 1fr; }
        }

        .field { display: flex; flex-direction: column; gap: 0.35rem; }

        label { font-size: 0.875rem; font-weight: 500; color: var(--text); }
        label .req { color: var(--danger); margin-left: 2px; }

        input, select, textarea {
            font: inherit;
            padding: 0.65rem 0.75rem;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #fff;
            color: var(--text);
            transition: border-color 0.15s, box-shadow 0.15s;
            width: 100%;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        input:invalid:not(:placeholder-shown),
        select:invalid:not(:placeholder-shown) { border-color: var(--danger); }

        .full { grid-column: 1 / -1; }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            justify-content: flex-end;
            margin-top: 0.5rem;
        }

        button {
            font: inherit;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.15s, transform 0.05s;
        }

        button:active { transform: translateY(1px); }
        button:disabled { opacity: 0.6; cursor: not-allowed; }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover:not(:disabled) { background: var(--primary-dark); }
        .btn-secondary { background: #e2e8f0; color: var(--text); }
        .btn-secondary:hover:not(:disabled) { background: #cbd5e1; }
        .btn-small { padding: 0.4rem 0.9rem; font-size: 0.85rem; }

        .status {
            margin-top: 1rem;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            font-size: 0.9rem;
            display: none;
        }

        .status.show { display: block; }
        .status.success { background: #dcfce7; color: #166534; }
        .status.error { background: #fee2e2; color: #991b1b; }
        .status.info { background: #dbeafe; color: #1e40af; }

        .kyc-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1.5rem;
            background: var(--card);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
        }

        .kyc-table th,
        .kyc-table td {
            padding: 0.75rem 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border);
            font-size: 0.9rem;
        }

        .kyc-table thead th {
            background: var(--primary);
            color: #fff;
            font-weight: 600;
        }

        .kyc-table tbody tr:last-child td { border-bottom: none; }
        .kyc-table tbody tr:nth-child(even) { background: #f8fafc; }
        .kyc-table .empty { text-align: center; color: var(--muted); padding: 1.5rem; }

        .kyc-table.pending thead th { background: var(--warning); }

        .badge {
            display: inline-block;
            min-width: 1.5rem;
            padding: 0.1rem 0.5rem;
            border-radius: 999px;
            background: var(--danger);
            color: #fff;
            font-size: 0.75rem;
            font-weight: 600;
            text-align: center;
            margin-left: 0.5rem;
            vertical-align: middle;
        }
        .badge.zero { background: var(--success); }

        .section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 2rem;
            margin-bottom: 0.25rem;
        }
        .section-head h2 { font-size: 1.25rem; margin: 0; }

        .pending-actions { display: flex; gap: 0.5rem; }

        .tag {
            display: inline-block;
            padding: 0.1rem 0.5rem;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .tag.waiting { background: #fef3c7; color: #92400e; }
        .tag.syncing { background: #dbeafe; color: #1e40af; }
        .tag.invalid { background: #fee2e2; color: #991b1b; }

        .hint { font-size: 0.75rem; color: var(--muted); margin-top: 0.25rem; }
    </style>
</head>

<body>
    <div class="container">
        <header>
            <h1>Customer KYC Information</h1>
            <p>Populate the fields with customer basic information</p>
            <div id="connPill" class="conn-pill online">
                <span class="dot"></span>
                <span id="connText">Online</span>
            </div>
        </header>

        <form id="kycForm" action="{{ route('kyc.store') }}" method="post" novalidate>
            @csrf

            <fieldset>
                <legend>Personal Information</legend>
                <div class="grid two-col">
                    <div class="field">
                        <label for="fname">First Name <span class="req">*</span></label>
                        <input type="text" name="fname" id="fname" placeholder="John" required
                            autocomplete="given-name">
                    </div>
                    <div class="field">
                        <label for="lname">Last Name <span class="req">*</span></label>
                        <input type="text" name="lname" id="lname" placeholder="Doe" required
                            autocomplete="family-name">
                    </div>
                    <div class="field">
                        <label for="dob">Date of Birth <span class="req">*</span></label>
                        <input type="date" name="dob" id="dob" required
                            max="{{ now()->subYears(15)->toDateString() }}">
                        <span class="hint">Must be at least 15 years old.</span>
                    </div>
                    <div class="field">
                        <label for="gender">Gender</label>
                        <select name="gender" id="gender">
                            <option value="">Select…</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
            </fieldset>

            @if ($errors->any())
                <div class="status show error">
                    <ul style="margin: 0; padding-left: 1.25rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="status show success">{{ session('success') }}</div>
            @endif

            <div class="actions">
                <button type="reset" class="btn-secondary">Reset</button>
                <button type="submit" class="btn-primary" id="submitBtn">Submit KYC</button>
            </div>

            <div id="status" class="status" role="status" aria-live="polite"></div>
        </form>

        <!-- Pending Sync Queue -->
        <div class="section-head">
            <h2>Pending Sync <span id="pendingCount" class="badge zero">0</span></h2>
            <div class="pending-actions">
                <button type="button" class="btn-secondary btn-small" id="syncNowBtn">Sync Now</button>
            </div>
        </div>
        <table class="kyc-table pending" id="pendingTable">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>DOB</th>
                    <th>Saved At</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <tr><td colspan="5" class="empty">All records synced ✓</td></tr>
            </tbody>
        </table>

        <!-- Synced Records from DB -->
        <h2 style="margin-top: 2.5rem; font-size: 1.25rem;">Submitted KYC Records</h2>
        <table class="kyc-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Date of Birth</th>
                    <th>Gender</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        <td>{{ $row->id }}</td>
                        <td>{{ $row->customer_id }}</td>
                        <td>{{ $row->fname }}</td>
                        <td>{{ $row->lname }}</td>
                        <td>{{ $row->dob }}</td>
                        <td>{{ $row->gender ?? '—' }}</td>
                        <td>{{ $row->created_at }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">No personal information found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
    /* ============================================================
       Sync endpoint (route: kyc.store)
       ============================================================ */
    const SYNC_URL = @json(route('kyc.store'));

    /* ============================================================
       UUID Helper (RFC 4122 v4, strict fallback)
       ============================================================ */
    function generateUUID() {
        if (typeof crypto !== 'undefined' && crypto.randomUUID) {
            return crypto.randomUUID();
        }
        const bytes = new Uint8Array(16);
        if (typeof crypto !== 'undefined' && crypto.getRandomValues) {
            crypto.getRandomValues(bytes);
        } else {
            for (let i = 0; i < 16; i++) bytes[i] = Math.random() * 256 | 0;
        }
        bytes[6] = (bytes[6] & 0x0f) | 0x40;
        bytes[8] = (bytes[8] & 0x3f) | 0x80;
        const hex = [...bytes].map(b => b.toString(16).padStart(2, '0'));
        return `${hex.slice(0,4).join('')}-${hex.slice(4,6).join('')}-${hex.slice(6,8).join('')}-${hex.slice(8,10).join('')}-${hex.slice(10,16).join('')}`;
    }

    /* ============================================================
       CSRF Helper — reads the freshest token available
       ============================================================ */
    function getCsrf() {
        const meta  = document.querySelector('meta[name="csrf-token"]')?.content;
        const input = document.querySelector('input[name="_token"]')?.value;
        return meta || input || '';
    }

    /* ============================================================
       IndexedDB Layer
       ============================================================ */
    const DB_NAME = 'kyc-offline';
    const STORE   = 'pending-kyc';
    const DB_VERSION = 5;

    function openDB() {
        return new Promise((resolve, reject) => {
            const req = indexedDB.open(DB_NAME, DB_VERSION);
            req.onupgradeneeded = (e) => {
                const db = e.target.result;
                if (!db.objectStoreNames.contains(STORE)) {
                    const store = db.createObjectStore(STORE, { keyPath: 'uuid' });
                    store.createIndex('synced', 'synced', { unique: false });
                } else {
                    const tx = e.target.transaction;
                    const oldStore = tx.objectStore(STORE);
                    if (oldStore.keyPath !== 'uuid') {
                        db.deleteObjectStore(STORE);
                        const store = db.createObjectStore(STORE, { keyPath: 'uuid' });
                        store.createIndex('synced', 'synced', { unique: false });
                    }
                }
            };
            req.onsuccess = () => resolve(req.result);
            req.onerror   = () => reject(req.error);
        });
    }

    async function addPending(record) {
        const db = await openDB();
        const uuid = generateUUID();
        return new Promise((resolve, reject) => {
            const tx = db.transaction(STORE, 'readwrite');
            tx.objectStore(STORE).add({
                ...record,
                uuid,
                synced: false,
                status: 'waiting',
                createdAt: new Date().toISOString()
            });
            tx.oncomplete = () => resolve({ ...record, uuid });
            tx.onerror    = () => reject(tx.error);
            tx.onabort    = () => reject(tx.error);
        });
    }

    async function getPending() {
        const db = await openDB();
        return new Promise((resolve, reject) => {
            const tx = db.transaction(STORE, 'readonly');
            const req = tx.objectStore(STORE).getAll();
            req.onsuccess = () => resolve(req.result.filter(r => !r.synced));
            req.onerror   = () => reject(req.error);
        });
    }

    async function updateRecord(uuid, patch) {
        const db = await openDB();
        return new Promise((resolve, reject) => {
            const tx = db.transaction(STORE, 'readwrite');
            const store = tx.objectStore(STORE);
            const req = store.get(uuid);
            req.onsuccess = () => {
                const rec = req.result;
                if (rec) {
                    Object.assign(rec, patch);
                    store.put(rec);
                }
            };
            req.onerror = () => reject(req.error);
            tx.oncomplete = () => resolve();
            tx.onerror    = () => reject(tx.error);
            tx.onabort    = () => reject(tx.error);
        });
    }

    async function deletePending(uuid) {
        const db = await openDB();
        return new Promise((resolve, reject) => {
            const tx = db.transaction(STORE, 'readwrite');
            tx.objectStore(STORE).delete(uuid);
            tx.oncomplete = () => resolve();
            tx.onerror    = () => reject(tx.error);
        });
    }

    async function purgeSynced() {
        const db = await openDB();
        return new Promise((resolve, reject) => {
            const tx = db.transaction(STORE, 'readwrite');
            const store = tx.objectStore(STORE);
            const req = store.openCursor();
            req.onsuccess = () => {
                const cursor = req.result;
                if (cursor) {
                    if (cursor.value.synced === true) {
                        cursor.delete();
                    }
                    cursor.continue();
                }
            };
            req.onerror = () => reject(req.error);
            tx.oncomplete = () => resolve();
            tx.onerror    = () => reject(tx.error);
            tx.onabort    = () => reject(tx.error);
        });
    }

    /* ============================================================
       DOM References & Helpers
       ============================================================ */
    const form         = document.getElementById("kycForm");
    const statusEl     = document.getElementById("status");
    const pendingBody  = document.querySelector("#pendingTable tbody");
    const pendingBadge = document.getElementById("pendingCount");
    const connPill     = document.getElementById("connPill");
    const connText     = document.getElementById("connText");
    const syncNowBtn   = document.getElementById("syncNowBtn");

    function showStatus(msg, type = "success") {
        statusEl.textContent = msg;
        statusEl.className = `status show ${type}`;
    }

    function escapeHtml(s) {
        return String(s ?? "").replace(/[&<>"']/g, c => ({
            "&": "&amp;", "<": "&lt;", ">": "&gt;",
            '"': "&quot;", "'": "&#39;"
        }[c]));
    }

    function updateConnectionUI() {
        if (navigator.onLine) {
            connPill.className = "conn-pill online";
            connText.textContent = "Online";
        } else {
            connPill.className = "conn-pill offline";
            connText.textContent = "Offline";
        }
    }

    /* ============================================================
       Form Submission — offline-first
       ============================================================ */
    form.addEventListener("submit", async (e) => {
        e.preventDefault();

        if (!form.reportValidity()) {
            showStatus("Please fill in all required fields correctly.", "error");
            return;
        }

        const data = Object.fromEntries(new FormData(form).entries());
        delete data._token;
        delete data.customer_id;

        try {
            await addPending(data);
            form.reset();
            showStatus(
                navigator.onLine
                    ? "Saved locally. Syncing…"
                    : "You're offline. Saved locally — will sync when online.",
                navigator.onLine ? "success" : "info"
            );
            await renderPendingTable();
            syncPending();
        } catch (err) {
            console.error(err);
            showStatus("Failed to save locally: " + err.message, "error");
        }
    });

    /* ============================================================
       Sync Engine
       - backoff tracked by timestamp (expires automatically)
       - syncing flag always released via try/finally
       - CSRF token refreshed on 419/401
       - 422 (validation) keeps the record but marks it invalid
       ============================================================ */
    let syncing = false;
    let backoffMs = 0;
    let backoffUntil = 0;
    const MAX_BACKOFF = 5 * 60_000;

    function isBackedOff() {
        return Date.now() < backoffUntil;
    }

    function scheduleBackoff() {
        backoffMs = Math.min(
            MAX_BACKOFF,
            (backoffMs || 5000) * 2 + Math.floor(Math.random() * 2000)
        );
        backoffUntil = Date.now() + backoffMs;
    }

    function clearBackoff() {
        backoffMs = 0;
        backoffUntil = 0;
    }

    async function refreshCsrfToken() {
        try {
            const r = await fetch(window.location.href, {
                credentials: 'same-origin',
                cache: 'no-store',
            });
            if (!r.ok) return false;
            const html = await r.text();
            const m = html.match(/name="csrf-token"\s+content="([^"]+)"/);
            if (m && m[1]) {
                const meta = document.querySelector('meta[name="csrf-token"]');
                if (meta) meta.content = m[1];
                const input = document.querySelector('input[name="_token"]');
                if (input) input.value = m[1];
                return true;
            }
        } catch (e) {
            console.warn('CSRF refresh failed:', e);
        }
        return false;
    }

    async function syncPending() {
        if (syncing) return;
        if (!navigator.onLine) {
            showStatus("Still offline — will retry when connected.", "info");
            return;
        }
        if (isBackedOff()) {
            console.debug("Backoff active until", new Date(backoffUntil).toLocaleTimeString());
            return;
        }

        const runSync = async () => {
            syncing = true;
            syncNowBtn.disabled = true;
            syncNowBtn.textContent = "Syncing…";

            let syncedCount = 0;
            let failedCount = 0;
            let retryableCount = 0;

            try {
                const pending = await getPending();

                for (const record of pending) {
                    await updateRecord(record.uuid, { status: 'syncing' });
                    await renderPendingTable();

                    try {
                        const { uuid, synced, status, createdAt, lastError, ...payload } = record;

                        const res = await fetch(SYNC_URL, {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "Accept": "application/json",
                                "X-Requested-With": "XMLHttpRequest",
                                "X-CSRF-TOKEN": getCsrf(),
                            },
                            body: JSON.stringify({ ...payload, uuid }),
                            credentials: "same-origin",
                            cache: "no-store",
                        });

                        if (res.ok) {
                            await updateRecord(uuid, { synced: true });
                            syncedCount++;
                        } else if (res.status === 419 || res.status === 401) {
                            console.warn("CSRF/session expired (", res.status, "); will retry.");
                            await updateRecord(uuid, { status: 'waiting' });
                            retryableCount++;
                            await refreshCsrfToken();
                            break; // stop this cycle; retry after backoff
                        } else if (res.status === 422) {
                            // Validation failure — keep the record but mark it invalid.
                            const body = await res.json().catch(() => ({}));
                            const errors = body.errors
                                ? Object.values(body.errors).flat().join(' ')
                                : (body.message || 'Validation failed');
                            console.warn("Validation failed (422):", body);
                            await updateRecord(uuid, {
                                status: 'invalid',
                                lastError: errors,
                            });
                            failedCount++;
                        } else if (res.status >= 400 && res.status < 500) {
                            const body = await res.json().catch(() => ({}));
                            console.warn("Server rejected (4xx):", res.status, body);
                            await deletePending(uuid);
                            failedCount++;
                        } else {
                            await updateRecord(uuid, { status: 'waiting' });
                            retryableCount++;
                        }
                    } catch (err) {
                        console.warn("Network error during sync:", err);
                        await updateRecord(record.uuid, { status: 'waiting' });
                        retryableCount++;
                        break;
                    }
                }
            } catch (err) {
                console.error("Sync cycle error:", err);
                retryableCount++;
            } finally {
                try { await purgeSynced(); } catch (e) { console.warn('purge failed', e); }

                syncing = false;
                syncNowBtn.disabled = false;
                syncNowBtn.textContent = "Sync Now";
                await renderPendingTable();

                if (retryableCount > 0) {
                    scheduleBackoff();
                } else {
                    clearBackoff();
                }

                if (syncedCount > 0) {
                    showStatus(
                        `Synced ${syncedCount} record${syncedCount > 1 ? 's' : ''}.` +
                        (failedCount ? ` ${failedCount} rejected.` : '') +
                        (retryableCount ? ` ${retryableCount} will retry.` : ''),
                        failedCount ? "info" : "success"
                    );
                    const stillPending = await getPending();
                    if (stillPending.length === 0) {
                        setTimeout(() => window.location.reload(), 1500);
                    }
                } else if (retryableCount > 0) {
                    showStatus(
                        "Could not sync right now (server/session issue). Will retry automatically.",
                        "info"
                    );
                } else if (failedCount > 0) {
                    showStatus(
                        `${failedCount} record${failedCount > 1 ? 's were' : ' was'} rejected by the server.`,
                        "error"
                    );
                }
            }
        };

        if (navigator.locks && navigator.locks.request) {
            try {
                await navigator.locks.request('kyc-sync', { ifAvailable: true }, async (lock) => {
                    if (!lock) {
                        console.debug("Another tab is syncing; skipping.");
                        return;
                    }
                    await runSync();
                });
            } catch (err) {
                console.warn('Lock failed, running unlocked:', err);
                await runSync();
            }
        } else {
            await runSync();
        }
    }

    /* ============================================================
       Pending Table Rendering
       ============================================================ */
    let renderQueued = false;

    async function renderPendingTable() {
        if (renderQueued) return;
        renderQueued = true;
        try {
            const pending = await getPending();
            pendingBadge.textContent = pending.length;
            pendingBadge.classList.toggle("zero", pending.length === 0);

            if (pending.length === 0) {
                pendingBody.innerHTML =
                    `<tr><td colspan="5" class="empty">All records synced ✓</td></tr>`;
                return;
            }

            pendingBody.innerHTML = pending.map(r => {
                let statusTag;
                if (r.status === 'syncing') {
                    statusTag = `<span class="tag syncing">Syncing…</span>`;
                } else if (r.status === 'invalid') {
                    const msg = r.lastError ? ` title="${escapeHtml(r.lastError)}"` : '';
                    statusTag = `<span class="tag invalid"${msg}>Invalid</span>`;
                } else {
                    statusTag = `<span class="tag waiting">Waiting</span>`;
                }

                return `
                    <tr>
                        <td>${escapeHtml(r.fname)} ${escapeHtml(r.lname)}</td>
                        <td>${escapeHtml(r.dob)}</td>
                        <td>${new Date(r.createdAt).toLocaleString()}</td>
                        <td>${statusTag}</td>
                        <td>
                            <button type="button" class="btn-secondary btn-small"
                                    data-remove-uuid="${escapeHtml(r.uuid)}">Remove</button>
                        </td>
                    </tr>
                `;
            }).join("");
        } finally {
            setTimeout(() => { renderQueued = false; }, 0);
        }
    }

    pendingBody.addEventListener('click', async (e) => {
        const btn = e.target.closest('[data-remove-uuid]');
        if (!btn) return;
        const uuid = btn.getAttribute('data-remove-uuid');
        if (!confirm("Remove this unsynced record? It will not be sent to the server.")) return;
        await deletePending(uuid);
        await renderPendingTable();
    });

    /* ============================================================
       Event Wiring
       ============================================================ */
    syncNowBtn.addEventListener("click", () => {
        clearBackoff();
        syncPending();
    });

    window.addEventListener("online", () => {
        updateConnectionUI();
        clearBackoff();
        showStatus("Back online — syncing pending records…", "info");
        syncPending();
    });

    window.addEventListener("offline", () => {
        updateConnectionUI();
        showStatus("You're offline. Changes will be saved locally.", "info");
    });

    setInterval(() => {
        if (navigator.onLine && !isBackedOff()) syncPending();
    }, 30000);

    // Boot
    (async function init() {
        updateConnectionUI();
        if (!navigator.onLine) {
            showStatus("You're offline. Changes will be saved locally.", "info");
        }
        await renderPendingTable();
        if (navigator.onLine) syncPending();
    })();

    /* ============================================================
       Service Worker Registration (PWA)
       ============================================================ */
    if ("serviceWorker" in navigator) {
        window.addEventListener("load", () => {
            navigator.serviceWorker.register("sw.js").catch(() => {});
        });
    }
    </script>
</body>

</html>