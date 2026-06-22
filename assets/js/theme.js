/**
 * WEBSITE MASJID & TPA DARUSSALAM - LOGIKA TEMA WORDPRESS (VANILLA JS)
 * Fokus: Kecepatan Maksimal, Pencegahan Error Lintas-Halaman, Zero Dependency
 */

document.addEventListener('DOMContentLoaded', () => {
    
    // ==========================================================================
    // 1. NAVIGASI UTAMA & HEADER SCROLL EFFEK
    // ==========================================================================
    const mainHeader = document.getElementById('mainHeader');
    const mobileToggle = document.getElementById('mobileToggle');
    const navMenu = document.getElementById('navMenu');
    
    if (mainHeader && mobileToggle && navMenu) {
        const menuOpenIcon = mobileToggle.querySelector('.menu-open');
        const menuCloseIcon = mobileToggle.querySelector('.menu-close');
        const navLinks = document.querySelectorAll('.nav-menu a');

        // Header shrink saat scroll
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                mainHeader.classList.add('scrolled');
            } else {
                mainHeader.classList.remove('scrolled');
            }
        });

        // Toggle menu handphone
        mobileToggle.addEventListener('click', () => {
            const isOpen = navMenu.classList.toggle('open');
            if (isOpen) {
                menuOpenIcon.style.display = 'none';
                menuCloseIcon.style.display = 'block';
            } else {
                menuOpenIcon.style.display = 'block';
                menuCloseIcon.style.display = 'none';
            }
        });

        // Tutup menu otomatis jika link diklik
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('open');
                menuOpenIcon.style.display = 'block';
                menuCloseIcon.style.display = 'none';
            });
        });
    }


    // ==========================================================================
    // 2. WIDGET JADWAL SHOLAT JOGJAKARTA & TIMER COUNTDOWN (HOMEPAGE ONLY)
    // ==========================================================================
    const prayerTimesWidget = document.getElementById('prayerTimesWidget');
    
    if (prayerTimesWidget) {
        const prayerTimes = {
            shubuh: '04:23',
            dhuhur: '11:39',
            ashar: '14:59',
            maghrib: '17:31',
            isya: '18:43'
        };

        const formatIndonesianDate = (date) => {
            const days = ['Ahad', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            return `${days[date.getDay()]}, ${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
        };

        const widgetDateEl = document.getElementById('widgetDate');
        if (widgetDateEl) {
            widgetDateEl.innerText = formatIndonesianDate(new Date());
        }

        const masjidSettings = window.masjidPremium || {};
        const prayerCity = masjidSettings.prayerCity || 'Yogyakarta';
        const prayerCountry = masjidSettings.prayerCountry || 'Indonesia';
        const prayerMethod = masjidSettings.prayerMethod || '20';

        async function updatePrayerTimesUI(timings) {
            prayerTimes.shubuh = timings.Fajr;
            prayerTimes.dhuhur = timings.Dhuhr;
            prayerTimes.ashar = timings.Asr;
            prayerTimes.maghrib = timings.Maghrib;
            prayerTimes.isya = timings.Isha;

            document.getElementById('shubuhTime').innerText = prayerTimes.shubuh;
            document.getElementById('dhuhurTime').innerText = prayerTimes.dhuhur;
            document.getElementById('asharTime').innerText = prayerTimes.ashar;
            document.getElementById('maghribTime').innerText = prayerTimes.maghrib;
            document.getElementById('isyaTime').innerText = prayerTimes.isya;
        }

        async function fetchByLatLng(lat, lng) {
            const response = await fetch(`https://api.aladhan.com/v1/timingsByLatitude?latitude=${lat}&longitude=${lng}&method=${prayerMethod}`);
            if (!response.ok) throw new Error('API lat/lng failed');
            const data = await response.json();
            await updatePrayerTimesUI(data.data.timings);
        }

        async function fetchByCity() {
            const response = await fetch(`https://api.aladhan.com/v1/timingsByCity?city=${encodeURIComponent(prayerCity)}&country=${encodeURIComponent(prayerCountry)}&method=${prayerMethod}`);
            if (!response.ok) throw new Error('API city failed');
            const data = await response.json();
            await updatePrayerTimesUI(data.data.timings);
        }

        async function fetchPrayerTimes() {
            try {
                if ('geolocation' in navigator) {
                    const position = await new Promise((resolve, reject) => {
                        navigator.geolocation.getCurrentPosition(resolve, reject, {
                            enableHighAccuracy: false,
                            timeout: 5000,
                            maximumAge: 86400000
                        });
                    });
                    await fetchByLatLng(position.coords.latitude, position.coords.longitude);
                    console.log('Jadwal sholat berdasarkan lokasi Anda.');
                } else {
                    throw new Error('Geolocation not available');
                }
            } catch {
                try {
                    await fetchByCity();
                    console.log('Jadwal sholat berdasarkan kota ' + prayerCity + '.');
                } catch {
                    console.warn('Gagal mengambil jadwal, menggunakan jadwal offline.');
                }
            }
            startPrayerCountdown();
        }

        function startPrayerCountdown() {
            const countdownEl = document.getElementById('prayerCountdown');
            const cards = {
                shubuh: document.getElementById('shubuhCard'),
                dhuhur: document.getElementById('dhuhurCard'),
                ashar: document.getElementById('asharCard'),
                maghrib: document.getElementById('maghribCard'),
                isya: document.getElementById('isyaCard')
            };

            function updateCountdown() {
                const now = new Date();
                const timeString = now.toTimeString().split(' ')[0]; // HH:MM:SS
                const [nowH, nowM, nowS] = timeString.split(':').map(Number);
                const nowInSeconds = (nowH * 3600) + (nowM * 60) + nowS;

                const prayerSeconds = {};
                for (const [key, value] of Object.entries(prayerTimes)) {
                    const [h, m] = value.split(':').map(Number);
                    prayerSeconds[key] = (h * 3600) + (m * 60);
                }

                let nextPrayer = 'shubuh';
                let diffSeconds = 0;
                let currentPrayerKey = 'isya';

                Object.values(cards).forEach(card => { if (card) card.classList.remove('active'); });

                if (nowInSeconds < prayerSeconds.shubuh) {
                    nextPrayer = 'shubuh';
                    currentPrayerKey = 'isya';
                    diffSeconds = prayerSeconds.shubuh - nowInSeconds;
                } else if (nowInSeconds < prayerSeconds.dhuhur) {
                    nextPrayer = 'dhuhur';
                    currentPrayerKey = 'shubuh';
                    diffSeconds = prayerSeconds.dhuhur - nowInSeconds;
                } else if (nowInSeconds < prayerSeconds.ashar) {
                    nextPrayer = 'ashar';
                    currentPrayerKey = 'dhuhur';
                    diffSeconds = prayerSeconds.ashar - nowInSeconds;
                } else if (nowInSeconds < prayerSeconds.maghrib) {
                    nextPrayer = 'maghrib';
                    currentPrayerKey = 'ashar';
                    diffSeconds = prayerSeconds.maghrib - nowInSeconds;
                } else if (nowInSeconds < prayerSeconds.isya) {
                    nextPrayer = 'isya';
                    currentPrayerKey = 'maghrib';
                    diffSeconds = prayerSeconds.isya - nowInSeconds;
                } else {
                    nextPrayer = 'shubuh';
                    currentPrayerKey = 'isya';
                    diffSeconds = (24 * 3600 - nowInSeconds) + prayerSeconds.shubuh;
                }

                if (cards[currentPrayerKey]) {
                    cards[currentPrayerKey].classList.add('active');
                }

                const h = Math.floor(diffSeconds / 3600);
                const m = Math.floor((diffSeconds % 3600) / 60);
                const s = diffSeconds % 60;

                const pad = (num) => String(num).padStart(2, '0');
                const label = nextPrayer.charAt(0).toUpperCase() + nextPrayer.slice(1);
                
                if (countdownEl) {
                    countdownEl.innerHTML = `<strong>${pad(h)}:${pad(m)}:${pad(s)}</strong> menuju waktu sholat <strong>${label}</strong> berikutnya.`;
                }
            }

            updateCountdown();
            setInterval(updateCountdown, 1000);
        }

        fetchPrayerTimes();
    }


    // ==========================================================================
    // 3. FILTER JADWAL KAJIAN (HOMEPAGE ONLY)
    // ==========================================================================
    const dayFilters = document.getElementById('dayFilters');
    const ustadzSelect = document.getElementById('ustadzSelect');
    const kajianSearch = document.getElementById('kajianSearch');
    const kajianGrid = document.getElementById('kajianGrid');
    
    if (kajianGrid) {
        const kajianCards = document.querySelectorAll('.kajian-card');
        const kajianEmptyState = document.getElementById('kajianEmptyState');
        
        let activeDay = 'all';
        let activeUstadz = 'all';
        let searchQuery = '';

        function filterKajian() {
            let visibleCount = 0;

            kajianCards.forEach(card => {
                const cardDay = card.getAttribute('data-day');
                const cardUstadz = card.getAttribute('data-ustadz');
                const cardTitle = card.querySelector('.kajian-title').innerText.toLowerCase();
                const cardMeta = card.querySelector('.kajian-meta').innerText.toLowerCase();
                
                const matchDay = (activeDay === 'all' || cardDay === activeDay);
                const matchUstadz = (activeUstadz === 'all' || cardUstadz === activeUstadz);
                const matchSearch = (cardTitle.includes(searchQuery) || cardMeta.includes(searchQuery) || cardUstadz.toLowerCase().includes(searchQuery));

                if (matchDay && matchUstadz && matchSearch) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            if (visibleCount === 0) {
                kajianGrid.style.display = 'none';
                kajianEmptyState.style.display = 'block';
            } else {
                kajianGrid.style.display = 'grid';
                kajianEmptyState.style.display = 'none';
            }
        }

        if (dayFilters) {
            dayFilters.addEventListener('click', (e) => {
                if (e.target.classList.contains('btn-filter')) {
                    dayFilters.querySelectorAll('.btn-filter').forEach(btn => btn.classList.remove('active'));
                    e.target.classList.add('active');
                    activeDay = e.target.getAttribute('data-day');
                    filterKajian();
                }
            });
        }

        if (ustadzSelect) {
            ustadzSelect.addEventListener('change', () => {
                activeUstadz = ustadzSelect.value;
                filterKajian();
            });
        }

        if (kajianSearch) {
            kajianSearch.addEventListener('input', () => {
                searchQuery = kajianSearch.value.toLowerCase().trim();
                filterKajian();
            });
        }
    }


    // ==========================================================================
    // 4. SISTEM FILTER & AGREGASI KEUANGAN TRANSPARAN (SUBPAGE ONLY - ULTRA FAST)
    // ==========================================================================
    const wpFinanceTable = document.getElementById('wpFinanceTable');
    const monthFilter = document.getElementById('monthFilter');
    
    if (wpFinanceTable && monthFilter) {
        const tableBody = document.getElementById('wpFinanceTableBody');
        const rows = tableBody.querySelectorAll('tr[data-date]');
        
        const totalInEl = document.getElementById('tableTotalIn');
        const totalOutEl = document.getElementById('tableTotalOut');
        const surplusEl = document.getElementById('tableSurplus');

        const formatRupiah = (number) => {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency', currency: 'IDR',
                minimumFractionDigits: 0, maximumFractionDigits: 0
            }).format(number);
        };

        function filterAndAggregateFinance() {
            const selectedMonth = monthFilter.value; // Format: YYYY-MM
            let totalIn = 0;
            let totalOut = 0;
            let visibleCount = 0;

            rows.forEach(row => {
                const rowDate = row.getAttribute('data-date');
                const rowType = row.getAttribute('data-type');
                const rowAmount = floatVal(row.getAttribute('data-amount'));

                if (rowDate === selectedMonth) {
                    row.style.display = 'table-row';
                    visibleCount++;
                    if (rowType === 'pemasukan') {
                        totalIn += rowAmount;
                    } else {
                        totalOut += rowAmount;
                    }
                } else {
                    row.style.display = 'none';
                }
            });

            // Handle empty rows
            const emptyRowId = 'empty-finance-row';
            let emptyRow = document.getElementById(emptyRowId);
            if (visibleCount === 0) {
                if (!emptyRow) {
                    emptyRow = document.createElement('tr');
                    emptyRow.id = emptyRowId;
                    emptyRow.innerHTML = `
                        <td colspan="6" class="text-center" style="padding:30px; text-align:center; color:var(--color-text-muted);">
                            Belum ada rincian mutasi kas pada bulan ini.
                        </td>
                    `;
                    tableBody.appendChild(emptyRow);
                } else {
                    emptyRow.style.display = 'table-row';
                }
            } else if (emptyRow) {
                emptyRow.style.display = 'none';
            }

            // Update baris tfoot total secara dinamis di browser
            totalInEl.innerText = formatRupiah(totalIn);
            totalOutEl.innerText = formatRupiah(totalOut);
            
            const surplus = totalIn - totalOut;
            if (surplus >= 0) {
                surplusEl.className = 'text-right text-green font-bold';
                surplusEl.innerText = `Surplus Kas: + ${formatRupiah(surplus)}`;
            } else {
                surplusEl.className = 'text-right text-red font-bold';
                surplusEl.innerText = `Defisit Kas: ${formatRupiah(surplus)}`;
            }
        }

        function floatVal(val) {
            return isNaN(parseFloat(val)) ? 0 : parseFloat(val);
        }

        // Listener perubahan bulan
        monthFilter.addEventListener('change', filterAndAggregateFinance);

        // Inisialisasi awal
        filterAndAggregateFinance();
    }


    // ==========================================================================
    // 5. PENANGANAN PRINT PDF & COPY REKENING BSI & VALIDASI FORM
    // ==========================================================================
    const btnPrintPDF = document.getElementById('btnPrintPDF');
    if (btnPrintPDF) {
        btnPrintPDF.addEventListener('click', () => {
            window.print();
        });
    }

    const btnCopyBank = document.getElementById('btnCopyBank');
    if (btnCopyBank) {
        btnCopyBank.addEventListener('click', () => {
            const bankAcc = document.getElementById('bankAcc').innerText;
            navigator.clipboard.writeText(bankAcc).then(() => {
                const origText = btnCopyBank.innerHTML;
                btnCopyBank.innerHTML = `
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-xs text-green">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    <span>Tersalin!</span>
                `;
                setTimeout(() => { btnCopyBank.innerHTML = origText; }, 2000);
            });
        });
    }

    // Formulir kontak dan pencarian artikel homepage
    const contactForm = document.getElementById('contactForm');
    const contactFeedback = document.getElementById('contactFeedback');
    
    if (contactForm && contactFeedback) {
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const name = document.getElementById('cName').value.trim();
            const email = document.getElementById('cEmail').value.trim();
            const subject = document.getElementById('cSubject').value;
            
            contactFeedback.className = 'form-feedback feedback-success';
            contactFeedback.innerText = `Syukron katsiron, ${name}. Pesan Anda tentang "${subject}" berhasil terkirim. Pengurus akan menghubungi Anda kembali via email di ${email}.`;
            contactFeedback.style.display = 'block';
            
            contactForm.reset();
            setTimeout(() => { contactFeedback.style.display = 'none'; }, 8000);
        });
    }

    const articleSearch = document.getElementById('articleSearch');
    if (articleSearch) {
        const articleItems = document.querySelectorAll('.article-item');
        articleSearch.addEventListener('input', () => {
            const query = articleSearch.value.toLowerCase().trim();
            articleItems.forEach(item => {
                const title = item.getAttribute('data-title').toLowerCase();
                const excerpt = item.querySelector('.article-excerpt').innerText.toLowerCase();
                const cat = item.getAttribute('data-category').toLowerCase();
                
                if (title.includes(query) || excerpt.includes(query) || cat.includes(query)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }


    // ==========================================================================
    // 6. FILTER GALERI & LIGHTBOX MODAL DYNAMIC
    // ==========================================================================
    const tabButtons = document.querySelectorAll('.btn-tab');
    const galleryItems = document.querySelectorAll('.gallery-item');
    const lightbox = document.getElementById('galleryLightbox');
    
    if (lightbox) {
        const lightboxClose = document.getElementById('lightboxClose');
        const lightboxPlaceholder = document.getElementById('lightboxPlaceholder');
        const lightboxCaption = document.getElementById('lightboxCaption');

        // Filter galeri
        tabButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                tabButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                
                const filter = btn.getAttribute('data-filter');
                galleryItems.forEach(item => {
                    const category = item.getAttribute('data-category');
                    if (filter === 'all' || category === filter) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });

        // Buka Lightbox
        galleryItems.forEach(item => {
            item.addEventListener('click', () => {
                const imgUrl = item.getAttribute('data-img') || '';
                const caption = item.getAttribute('data-caption') || item.querySelector('h4').innerText;
                const icon = item.querySelector('.gallery-placeholder-bg').innerText;
                const bgStyle = item.querySelector('.gallery-placeholder-bg').getAttribute('style');
                
                const container = document.getElementById('lightboxImgContainer');
                if (imgUrl) {
                    lightboxPlaceholder.innerHTML = '<img src="' + imgUrl + '" alt="' + caption + '" style="max-width:100%;max-height:70vh;border-radius:8px;display:block;margin:0 auto;" />';
                    lightboxPlaceholder.style.background = 'none';
                    lightboxPlaceholder.style.fontSize = '0';
                    if (container) container.classList.add('has-image');
                } else {
                    lightboxPlaceholder.innerText = icon || '🕌';
                    if (bgStyle) {
                        lightboxPlaceholder.setAttribute('style', bgStyle + '; font-size: 7rem;');
                    } else {
                        lightboxPlaceholder.style.background = '#064e3b';
                        lightboxPlaceholder.style.fontSize = '7rem';
                    }
                    if (container) container.classList.remove('has-image');
                }
                lightboxCaption.innerText = caption;
                
                lightbox.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            });
        });

        const closeLightbox = () => {
            lightbox.style.display = 'none';
            document.body.style.overflow = 'auto';
        };

        if (lightboxClose) lightboxClose.addEventListener('click', closeLightbox);
        lightbox.addEventListener('click', (e) => { if (e.target === lightbox) closeLightbox(); });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && lightbox.style.display === 'flex') closeLightbox(); });
    }

});
