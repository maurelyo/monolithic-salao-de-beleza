$(document).ready(function() {

    // let calendarEl = document.getElementById('calendar');
    let calendarEl = $('#calendar')[0];
    // console.log(calendarEl);
    // console.log(calendarEl1.get());
    let calendar = new FullCalendar.Calendar(calendarEl, {
        plugins: [ 'interaction', 'dayGrid', 'timeGrid', 'list', 'resourceDayGrid', 'resourceTimeGrid' ],
        header: {
            center: 'resourceTimeGridDay,timeGridWeek',
        },
        resources: profissionais,
        events: '/eventos'
    });
    calendar.render();
});
