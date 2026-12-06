/**
 * CampusMate - Main Application JavaScript
 * Validasi client-side, filter interaktif, pengingat deadline, dan utilitas UI
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Password Visibility Toggle
    const togglePassBtns = document.querySelectorAll('.toggle-password');
    togglePassBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            if (input) {
                if (input.type === 'password') {
                    input.type = 'text';
                    this.innerHTML = '<i class="bi bi-eye-slash"></i>';
                } else {
                    input.type = 'password';
                    this.innerHTML = '<i class="bi bi-eye"></i>';
                }
            }
        });
    });

    // 2. Demo Account Quick Fill Helper (Memudahkan pengujian & demonstrasi kelas)
    const btnFillDemo = document.getElementById('btnFillDemo');
    if (btnFillDemo) {
        btnFillDemo.addEventListener('click', function (e) {
            e.preventDefault();
            const emailInput = document.getElementById('email');
            const passInput = document.getElementById('password');
            if (emailInput && passInput) {
                emailInput.value = 'mahasiswa@campusmate.id';
                passInput.value = 'password123';
            }
        });
    }

    // 3. Client-side Schedule Time Validation (end_time > start_time)
    const scheduleForm = document.getElementById('scheduleForm');
    if (scheduleForm) {
        scheduleForm.addEventListener('submit', function (e) {
            const startInput = document.getElementById('start_time');
            const endInput = document.getElementById('end_time');
            if (startInput && endInput && startInput.value && endInput.value) {
                if (endInput.value <= startInput.value) {
                    e.preventDefault();
                    alert('Waktu selesai harus lebih besar daripada waktu mulai perkuliahan.');
                    endInput.focus();
                }
            }
        });
    }

    // 4. Auto-update Day of Week from Date Picker
    const dateInput = document.getElementById('schedule_date');
    const daySelect = document.getElementById('day_of_week');
    if (dateInput && daySelect) {
        dateInput.addEventListener('change', function () {
            if (this.value) {
                const dateObj = new Date(this.value);
                const daysIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                const dayIndex = dateObj.getDay();
                daySelect.value = daysIndo[dayIndex];
            }
        });
    }

    // 5. Realtime Client-side Search Filter for Schedules & Tasks
    const searchFilterInput = document.getElementById('clientSearchFilter');
    if (searchFilterInput) {
        searchFilterInput.addEventListener('input', function () {
            const filter = this.value.toLowerCase();
            const filterItems = document.querySelectorAll('.searchable-item');
            filterItems.forEach(item => {
                const text = item.textContent.toLowerCase();
                if (text.includes(filter)) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }

    // 6. Export to PDF / Print Trigger
    const btnPrint = document.getElementById('btnPrintReport');
    if (btnPrint) {
        btnPrint.addEventListener('click', function (e) {
            e.preventDefault();
            window.print();
        });
    }
});
