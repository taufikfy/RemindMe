<div class="rm-form-card">
    <div class="d-flex align-items-center justify-content-between gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-1" id="formTitleMeeting" style="font-size: 1.3rem;">Tambah Jadwal Meeting</h3>
            <p class="mb-0 small" style="color: var(--rm-text-muted);">Atur waktu rapat tim, agenda pembahasan, dan catatan pertemuan.</p>
        </div>
        <button type="button" class="btn-rm-outline py-1 px-3" data-nav="meetingLink">
            <i class="bi bi-arrow-left"></i> Kembali
        </button>
    </div>

    <form action="/StudentPlanning/input_meeting" method="post" id="meetingForm" data-nav-after-submit="meetingLink">
        <input type="hidden" name="id_meeting" id="id_meeting">

        <div class="row g-3">
            <div class="col-12 col-sm-6">
                <label for="dateMeeting" class="rm-form-label">Tanggal</label>
                <input class="form-control rm-input" type="date" name="date" id="dateMeeting" required>
            </div>
            <div class="col-12 col-sm-6">
                <label for="timeMeeting" class="rm-form-label">Waktu</label>
                <input class="form-control rm-input" type="time" name="time" id="timeMeeting" required>
            </div>
            <div class="col-12">
                <label for="activityMeeting" class="rm-form-label">Agenda Meeting</label>
                <input class="form-control rm-input" type="text" name="activity" id="activityMeeting" placeholder="Contoh: Review progres sprint 2" required>
            </div>
            <div class="col-12">
                <label for="notesMeeting" class="rm-form-label">Catatan / Link Meeting</label>
                <textarea class="form-control rm-input" rows="3" name="notes" id="notesMeeting" placeholder="Tautan Zoom/Meet atau poin pembahasan..."></textarea>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3" style="border-top: 1px solid var(--rm-border);">
            <button type="button" class="btn-rm-outline" data-nav="meetingLink">Batal</button>
            <button type="submit" class="btn-rm-primary" id="submitButtonMeeting">Simpan</button>
        </div>
    </form>
</div>
