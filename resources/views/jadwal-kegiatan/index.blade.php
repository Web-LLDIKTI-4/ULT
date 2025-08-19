<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo="{{ $setting->logo }}">
    <x-slot:title>Jadwal Kegiatan</x-slot:title>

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