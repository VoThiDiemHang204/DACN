<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Lịch của tôi
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="text-sm">Bác sĩ: <strong>{{ $bacSi->ho_ten }}</strong></div>
            <div id="calendar" class="bg-white dark:bg-gray-800 p-4 rounded shadow"
                data-events-url="{{ route('doctor.calendar.events') }}"></div>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('calendar');
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'timeGridWeek',
                locale: 'vi',
                slotMinTime: '07:00:00',
                slotMaxTime: '20:00:00',
                height: 'auto',
                nowIndicator: true,
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                events: {
                    url: calendarEl.dataset.eventsUrl,
                    method: 'GET',
                    failure() {
                        alert('Không tải được dữ liệu lịch.');
                    }
                }
            });
            calendar.render();
        });
    </script>
</x-app-layout>