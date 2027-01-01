const DB_NAME = 'kyc-offline-v2';   // new name → fresh store, no migration
const STORE = 'pending-kyc';
const DB_VERSION = 1;

function openDB() {
  return new Promise((resolve, reject) => {
    const req = indexedDB.open(DB_NAME, DB_VERSION);
    req.onupgradeneeded = (e) => {
      const db = e.target.result;
      if (!db.objectStoreNames.contains(STORE)) {
        const store = db.createObjectStore(STORE, { keyPath: 'uuid' });
        store.createIndex('synced', 'synced', { unique: false });
      }
    };
    req.onsuccess = () => resolve(req.result);
    req.onerror   = () => reject(req.error);
  });
}

function generateUUID() {
  if (typeof crypto !== 'undefined' && crypto.randomUUID) return crypto.randomUUID();
  return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, c => {
    const r = Math.random() * 16 | 0;
    const v = c === 'x' ? r : (r & 0x3 | 0x8);
    return v.toString(16);
  });
}

async function addPending(record) {
  const db = await openDB();
  const uuid = generateUUID();
  return new Promise((resolve, reject) => {
    const tx = db.transaction(STORE, 'readwrite');
    const req = tx.objectStore(STORE).add({
      ...record,
      uuid,
      synced: false,
      status: 'waiting',
      createdAt: new Date().toISOString()
    });
    req.onsuccess = () => resolve({ ...record, uuid });
    req.onerror   = () => reject(req.error);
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
      resolve();
    };
    req.onerror = () => reject(req.error);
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