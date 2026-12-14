/**
 * Satu pintu pembaruan langsung. Fase 1 memakai polling.
 * TODO(fase-2): ganti isi kedua fungsi dengan Laravel Echo; pemanggil tidak berubah.
 */
const FINAL_STATUSES = ['selesai', 'dibatalkan'];

const interval = () => (Number(document.querySelector('meta[name="poll-interval"]')?.content) || 5) * 1000;

/** Panggil `callback(payload)` setiap status pesanan diambil. Mengembalikan fungsi berhenti. */
export function subscribeOrder(ulid, callback) {
    let timer = null;
    let stopped = false;

    const poll = async () => {
        try {
            const response = await fetch(`/pesanan/${ulid}/status`, {
                headers: { Accept: 'application/json' },
                cache: 'no-store',
            });

            if (response.ok) {
                const payload = await response.json();

                if (stopped) {
                    return;
                }

                await callback(payload);

                if (FINAL_STATUSES.includes(payload.status)) {
                    return;
                }
            }
        } catch {
            // Jaringan putus: coba lagi pada putaran berikutnya.
        }

        if (!stopped) {
            timer = setTimeout(poll, interval());
        }
    };

    timer = setTimeout(poll, interval());

    return () => {
        stopped = true;
        clearTimeout(timer);
    };
}

/**
 * Daftar pesanan satu warung (kasir, dapur). Fase 1: tidak ada endpoint daftar, jadi `callback`
 * hanya dipanggil berkala dan pemanggil memuat ulang datanya sendiri.
 */
export function subscribeUmkmOrders(umkmId, callback) {
    const timer = setInterval(() => callback({ umkmId }), interval());

    return () => clearInterval(timer);
}
