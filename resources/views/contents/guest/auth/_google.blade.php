{{-- Tombol login Google (Firebase). Tampil hanya bila FIREBASE_* sudah diisi di .env --}}
@if (\App\Services\FirebaseAuth::enabled())
    @php
        $fbConfig = [
            'apiKey' => config('services.firebase.api_key'),
            'authDomain' => config('services.firebase.auth_domain') ?: config('services.firebase.project_id') . '.firebaseapp.com',
            'projectId' => config('services.firebase.project_id'),
            'appId' => config('services.firebase.app_id'),
        ];
    @endphp
    <button type="button" class="au-google" id="googleBtn">
        <svg width="20" height="20" viewBox="0 0 48 48" aria-hidden="true"><path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.4-.4-3.5z"/><path fill="#FF3D00" d="m6.3 14.7 6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/><path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.3-.1-2.4-.4-3.5z"/></svg>
        <span>{{ $label ?? 'Masuk dengan Google' }}</span>
    </button>
    <div class="au-google-err" id="googleErr" role="alert" hidden></div>
    <div class="au-or"><span>atau dengan email</span></div>

    <script type="module">
        import { initializeApp } from 'https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js';
        import { getAuth, GoogleAuthProvider, signInWithPopup, signOut } from 'https://www.gstatic.com/firebasejs/10.12.2/firebase-auth.js';

        const app = initializeApp(@json($fbConfig));
        const auth = getAuth(app);
        auth.languageCode = 'id';
        const provider = new GoogleAuthProvider();
        provider.setCustomParameters({ prompt: 'select_account' });

        const btn = document.getElementById('googleBtn'), err = document.getElementById('googleErr');
        const label = btn.innerHTML;
        const showErr = (m) => { err.textContent = m; err.hidden = false; };
        const busy = (on) => { btn.disabled = on; btn.innerHTML = on ? '<span class="spinner-border spinner-border-sm"></span> <span>Menghubungkan ke Google…</span>' : label; };
        const inApp = /FBAN|FBAV|Instagram|Line\/|TikTok|; wv\)/i.test(navigator.userAgent);

        btn.addEventListener('click', async () => {
            err.hidden = true;
            if (inApp) { showErr('Login Google tidak bisa dari browser bawaan aplikasi (Instagram/Facebook/TikTok). Buka halaman ini di Chrome atau Safari, atau masuk dengan email.'); return; }
            busy(true);
            try {
                const cred = await signInWithPopup(auth, provider);
                const idToken = await cred.user.getIdToken();
                const res = await fetch(@json(route('customer.google')), {
                    method: 'POST', credentials: 'same-origin',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': @json(csrf_token()) },
                    body: JSON.stringify({ id_token: idToken }),
                });
                signOut(auth).catch(() => {});
                const data = await res.json().catch(() => ({}));
                if (res.ok && data.redirect) { window.location.href = data.redirect; return; }
                if (res.status === 419) { showErr('Halaman kedaluwarsa. Muat ulang halaman lalu coba lagi.'); }
                else if (res.status === 302 || res.redirected) { window.location.href = @json(route('account.dashboard')); return; }
                else showErr(data.message || 'Login Google gagal. Silakan coba lagi.');
            } catch (e) {
                const code = e && e.code || '';
                if (code === 'auth/popup-closed-by-user' || code === 'auth/cancelled-popup-request') { /* dibatalkan pengguna */ }
                else if (code === 'auth/popup-blocked') showErr('Jendela login diblokir browser. Izinkan pop-up untuk situs ini lalu coba lagi.');
                else if (code === 'auth/unauthorized-domain') showErr('Domain website belum diizinkan di Firebase (Authorized domains).');
                else if (code === 'auth/network-request-failed') showErr('Koneksi internet bermasalah. Coba lagi.');
                else { console.error(e); showErr('Login Google gagal. Silakan coba lagi atau masuk dengan email.'); }
            }
            busy(false);
        });
    </script>
@endif
