<div class="rm-page-header">
    <div>
        <h2 class="rm-page-heading"><i class="bi bi-calendar3 text-primary"></i> Kalender Akademik</h2>
        <p class="rm-page-subtitle">Klik tanggal mana pun untuk menambahkan atau melihat catatan harian Anda.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Interactive Month Grid -->
    <div class="col-12 col-lg-7">
        <div class="rm-card h-100">
            <div class="rm-card-body">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-4">
                    <div class="d-flex align-items-center gap-2 min-w-0">
                        <button type="button" id="prevMonth" class="btn-rm-icon flex-shrink-0" aria-label="Bulan sebelumnya">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                        <button type="button" id="nextMonth" class="btn-rm-icon flex-shrink-0" aria-label="Bulan berikutnya">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                        <h4 id="monthYear" class="fw-bold mb-0 ms-1 text-truncate" style="font-size: 1.08rem;"></h4>
                    </div>
                    <button type="button" id="todayMonth" class="btn-rm-outline py-1 px-3 flex-shrink-0 text-nowrap" style="font-size: 0.82rem;">
                        Hari Ini
                    </button>
                </div>

                <div id="calendar" class="rm-calendar-grid"></div>

                <div class="d-flex flex-wrap align-items-center gap-3 mt-4 pt-3 small" style="border-top: 1px solid var(--rm-border); color: var(--rm-text-muted);">
                    <span class="d-inline-flex align-items-center gap-2">
                        <span style="width:12px;height:12px;border-radius:4px;border:2px solid var(--rm-primary-vivid);background:var(--rm-primary-soft);display:inline-block;"></span>
                        Hari Ini
                    </span>
                    <span class="d-inline-flex align-items-center gap-2">
                        <span style="width:8px;height:8px;border-radius:50%;background:var(--rm-warning);display:inline-block;"></span>
                        Ada Catatan
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Selected Date Notes Panel -->
    <div class="col-12 col-lg-5">
        <div class="rm-card h-100">
            <div class="rm-card-body d-flex flex-column h-100">
                <div class="mb-3">
                    <span class="rm-badge rm-badge-green mb-2"><i class="bi bi-sticky"></i> Catatan Tanggal</span>
                    <h5 id="selectedDateText" class="fw-bold mb-0" style="color: var(--rm-text);">Pilih tanggal di kalender</h5>
                </div>

                <form id="noteForm" class="d-flex flex-column flex-grow-1">
                    <div class="mb-3 flex-grow-1">
                        <label for="noteInput" class="rm-form-label">Isi Catatan</label>
                        <textarea id="noteInput" class="form-control rm-input" rows="7" placeholder="Tuliskan agenda, pengingat, atau catatan untuk tanggal ini..."></textarea>
                    </div>
                    <div id="calendarFeedback" class="small fw-semibold mb-2"></div>
                    <div class="d-flex flex-wrap gap-2 mt-auto pt-2">
                        <button type="submit" class="btn-rm-primary flex-grow-1">
                            <i class="bi bi-check-lg"></i> Simpan Catatan
                        </button>
                        <button type="button" id="deleteNote" class="btn-rm-danger-soft">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
