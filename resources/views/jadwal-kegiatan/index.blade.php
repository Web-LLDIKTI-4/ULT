<x-app>
    <x-slot:title>Jadwal Kegiatan LLDIKTI</x-slot:title>

    <div class="card p-3">
        <div id="calendar"></div>
    </div>

    <script> 
        document.addEventListener('DOMContentLoaded', function () {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth, timeGridWeek, timeGridDay'
                },  
                locale: 'id',
                timeZone: 'Asia/Jakarta',
                events: @json($events)
            });
            calendar.render();
        });
    </script>
</x-app>
