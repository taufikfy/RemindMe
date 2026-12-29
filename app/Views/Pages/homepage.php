<?php echo $this->extend('Components/sidebar'); ?>
<?php echo $this->section('content'); ?>

    <!-- Profile -->
    <div class="profileLink-content content hidden">
        <?= $this->include('Pages/profile/profile') ?>
    </div>

    <!-- Home Dashboard -->
    <div class="homeLink-content content">
        <?= $this->include('Pages/home/home') ?>
    </div>

    <!-- Manajemen & Monitoring Hub -->
    <div class="managementLink-content content hidden">
        <?= $this->include('Pages/M&M/m&m') ?>
    </div>

    <!-- To-Do List MM -->
    <div class="todoListMMLink-content content hidden">
        <?= $this->include('Pages/M&M/TodoList/todoList') ?>
    </div>
    <div class="inputTodoListMMLink-content content hidden">
        <?= $this->include('Pages/M&M/TodoList/inputTodoList') ?>
    </div>

    <!-- Jadwal Belajar -->
    <div class="belajarLink-content content hidden">
        <?= $this->include('Pages/M&M/Belajar/jadwalBelajar') ?>
    </div>
    <div class="inputBelajarLink-content content hidden">
        <?= $this->include('Pages/M&M/Belajar/inputJadwalBelajar') ?>
    </div>

    <!-- Mata Kuliah & Catatan & Materi -->
    <div class="mataKuliahLink-content content hidden">
        <?= $this->include('Pages/M&M/mataKuliah/mataKuliah') ?>
    </div>
    <div class="inputMataKuliahLink-content content hidden">
        <?= $this->include('Pages/M&M/mataKuliah/inputMataKuliah') ?>
    </div>
    <div class="catatanLink-content content hidden">
        <?= $this->include('Pages/M&M/mataKuliah/catatan') ?>
    </div>
    <div class="inputCatatanLink-content content hidden">
        <?= $this->include('Pages/M&M/mataKuliah/inputCatatan') ?>
    </div>
    <div class="detailMataKuliahLink-content content hidden">
        <?= $this->include('Pages/M&M/mataKuliah/detailMataKuliah') ?>
    </div>
    <div class="inputDetailMataKuliahLink-content content hidden">
        <?= $this->include('Pages/M&M/mataKuliah/inputDetailMataKuliahMateri') ?>
    </div>

    <!-- Tugas -->
    <div class="tugasLink-content content hidden">
        <?= $this->include('Pages/M&M/tugas/tugas') ?>
    </div>
    <div class="createTugas-content content hidden">
        <?= $this->include('Pages/M&M/tugas/inputTugas') ?>
    </div>

    <!-- Timeline Tugas -->
    <div class="timeLineLink-content content hidden">
        <?= $this->include('Pages/M&M/timeLineTugas/timelineTugas') ?>
    </div>
    <div class="inputTimelineTugas-content content hidden">
        <?= $this->include('Pages/M&M/timeLineTugas/inputTimelineTugas') ?>
    </div>

    <!-- Jadwal Kuliah -->
    <div class="jadwalKuliahLink-content content hidden">
        <?= $this->include('Pages/M&M/jadwalKuliah/jadwalKuliah') ?>
    </div>
    <div class="createJadwalKuliah-content content hidden">
        <?= $this->include('Pages/M&M/jadwalKuliah/inputJadwalKuliah') ?>
    </div>

    <!-- Jadwal Ujian -->
    <div class="jadwalUjianLink-content content hidden">
        <?= $this->include('Pages/M&M/jadwalUjian/jadwalUjian') ?>
    </div>
    <div class="createJadwalUjian-content content hidden">
        <?= $this->include('Pages/M&M/jadwalUjian/inputJadwalUjian') ?>
    </div>

    <!-- Group Project Hub & Sub-views -->
    <div class="groupLink-content content hidden">
        <?= $this->include('Pages/groupProject/groupProject') ?>
    </div>
    <div class="projectLink-content content hidden">
        <?= $this->include('Pages/groupProject/project/project') ?>
    </div>
    <div class="inputProjectLink-content content hidden">
        <?= $this->include('Pages/groupProject/project/inputProject') ?>
    </div>
    <div class="todoListLink-content content hidden">
        <?= $this->include('Pages/groupProject/todoList/todoList') ?>
    </div>
    <div class="inputTodoListLink-content content hidden">
        <?= $this->include('Pages/groupProject/todoList/inputTodoList') ?>
    </div>
    <div class="meetingLink-content content hidden">
        <?= $this->include('Pages/groupProject/meeting/meeting') ?>
    </div>
    <div class="inputMeetingLink-content content hidden">
        <?= $this->include('Pages/groupProject/meeting/inputMeeting') ?>
    </div>

    <!-- Kalender -->
    <div class="calendarLink-content content hidden">
        <?= $this->include('Pages/calender/calender') ?>
    </div>

    <script>
        (function () {
            const monthNames = [
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];
            const dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

            let selectedDateStr = null;
            let currentYear = new Date().getFullYear();
            let currentMonth = new Date().getMonth();
            let notes = {};

            function setCalendarFeedback(text, isError = false) {
                const el = document.getElementById('calendarFeedback');
                if (!el) return;
                el.textContent = text;
                el.className = 'small fw-semibold mt-2 ' + (isError ? 'text-danger' : 'text-primary');
                if (text) {
                    setTimeout(() => {
                        if (el.textContent === text) el.textContent = '';
                    }, 3000);
                }
            }

            async function fetchNotes(year, month) {
                try {
                    const response = await fetch(`StudentPlanning/getNotes?year=${year}&month=${month}`);
                    notes = await response.json();
                } catch (err) {
                    notes = {};
                }
            }

            async function createCalendar(year, month) {
                await fetchNotes(year, month);
                const calendar = document.getElementById('calendar');
                const monthYear = document.getElementById('monthYear');
                if (!calendar || !monthYear) return;

                calendar.innerHTML = '';

                const today = new Date();
                const currentDay = today.getDate();
                const todayMonth = today.getMonth();
                const todayYear = today.getFullYear();

                monthYear.textContent = `${monthNames[month]} ${year}`;

                dayNames.forEach(day => {
                    const dayNameCell = document.createElement('div');
                    dayNameCell.className = 'day-name';
                    dayNameCell.textContent = day;
                    calendar.appendChild(dayNameCell);
                });

                const firstDayOfMonth = new Date(year, month, 1).getDay();
                const daysInMonth = new Date(year, month + 1, 0).getDate();

                for (let i = 0; i < firstDayOfMonth; i++) {
                    const emptyCell = document.createElement('div');
                    emptyCell.className = 'day empty';
                    calendar.appendChild(emptyCell);
                }

                for (let i = 1; i <= daysInMonth; i++) {
                    const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(i).padStart(2, '0')}`;
                    const dayCell = document.createElement('div');
                    dayCell.className = 'day';
                    dayCell.dataset.date = dateStr;

                    if (i === currentDay && month === todayMonth && year === todayYear) {
                        dayCell.classList.add('today');
                    }
                    if (selectedDateStr === dateStr) {
                        dayCell.classList.add('selected');
                    }

                    const numSpan = document.createElement('span');
                    numSpan.textContent = i;
                    dayCell.appendChild(numSpan);

                    if (notes[dateStr]) {
                        const dot = document.createElement('span');
                        dot.className = 'note-dot';
                        dot.title = 'Memiliki catatan';
                        dayCell.appendChild(dot);
                    }

                    dayCell.addEventListener('click', () => selectDate(dayCell, year, month, i));
                    calendar.appendChild(dayCell);
                }
            }

            function selectDate(element, year, month, day) {
                document.querySelectorAll('#calendar .day.selected').forEach(el => el.classList.remove('selected'));
                if (element) element.classList.add('selected');

                const selectedDate = new Date(year, month, day);
                const dayName = dayNames[selectedDate.getDay()];
                const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                selectedDateStr = dateStr;

                document.getElementById('selectedDateText').textContent = `${dayName}, ${day} ${monthNames[month]} ${year}`;
                document.getElementById('noteInput').value = notes[dateStr] || '';
                document.getElementById('noteForm').dataset.date = dateStr;
            }

            async function saveNote() {
                const noteInput = document.getElementById('noteInput').value.trim();
                const date = document.getElementById('noteForm').dataset.date;
                if (!date) {
                    setCalendarFeedback('Pilih tanggal di kalender terlebih dahulu.', true);
                    return;
                }
                await fetch('StudentPlanning/saveNote', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ date, note: noteInput })
                });
                await createCalendar(currentYear, currentMonth);
                const [y, m, d] = date.split('-').map(Number);
                const cell = document.querySelector(`#calendar .day[data-date="${date}"]`);
                selectDate(cell, y, m - 1, d);
                setCalendarFeedback('Catatan berhasil disimpan.');
                if (typeof window.showToast === 'function') window.showToast('Catatan kalender berhasil disimpan.', 'success');
            }

            async function deleteNote() {
                const date = document.getElementById('noteForm').dataset.date;
                if (!date) {
                    setCalendarFeedback('Pilih tanggal yang ingin dihapus catatannya.', true);
                    return;
                }
                await fetch('StudentPlanning/deleteNote', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ date })
                });
                await createCalendar(currentYear, currentMonth);
                document.getElementById('noteInput').value = '';
                setCalendarFeedback('Catatan dihapus.');
                if (typeof window.showToast === 'function') window.showToast('Catatan kalender berhasil dihapus.', 'success');
            }

            function navigateMonth(offset) {
                currentMonth += offset;
                if (currentMonth < 0) {
                    currentMonth = 11;
                    currentYear--;
                } else if (currentMonth > 11) {
                    currentMonth = 0;
                    currentYear++;
                }
                createCalendar(currentYear, currentMonth);
            }

            document.addEventListener('DOMContentLoaded', function () {
                document.getElementById('prevMonth')?.addEventListener('click', () => navigateMonth(-1));
                document.getElementById('nextMonth')?.addEventListener('click', () => navigateMonth(1));
                document.getElementById('todayMonth')?.addEventListener('click', () => {
                    const now = new Date();
                    currentYear = now.getFullYear();
                    currentMonth = now.getMonth();
                    createCalendar(currentYear, currentMonth);
                });

                document.getElementById('noteForm')?.addEventListener('submit', function (e) {
                    e.preventDefault();
                    saveNote();
                });

                document.getElementById('deleteNote')?.addEventListener('click', deleteNote);

                createCalendar(currentYear, currentMonth);
            });
        })();
    </script>
<?php echo $this->endSection(); ?>
