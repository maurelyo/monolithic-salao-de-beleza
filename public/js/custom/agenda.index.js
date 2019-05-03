$(document).ready(function() {
    let calendarEl = $('#calendar')[0];
    let calendar = new FullCalendar.Calendar(calendarEl, {
        plugins: ['dayGrid'],
        header: {
            center: 'timeGridWeek',
        },
        resources: [{"id":"25058310-2a54-11e9-a75a-65d659098ee9","no_profissional":"Bibiane Nogueira"},{"id":"a4d76c60-2e00-11e9-a437-adf87a2e0b47","no_profissional":"Bruna Rodrigues"},{"id":"0a724530-2ecf-11e9-ae31-a74d5ccf0f91","no_profissional":"Fernanda Rodrigues"},{"id":"ceb42420-2e01-11e9-af17-45affef7a94b","no_profissional":"Francislene Rodrigues"},{"id":"772cc9f0-2e31-11e9-b212-c5d48f9a60a3","no_profissional":"Hercules Lopes"},{"id":"0f2d45a0-2e02-11e9-aa79-ef3abdc65940","no_profissional":"Marli de Matos"},{"id":"4530f700-2e02-11e9-ae6d-ffeb6c01f7f4","no_profissional":"Marly Francisca"},{"id":"5c1609b0-312d-11e9-9337-eda96c6f264e","no_profissional":"Tatiane Rodrigues"}],
        events: '/eventos'
    });
    calendar.render();
});
