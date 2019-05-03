$(document).ready(function() {

    /* initialize the external events
    -----------------------------------------------------------------*/


    let calendarEl = $('#calendar')[0];
    let arrCores = ['#b71c1c','#4a148c','#1a237e','#01579b','#004d40','#33691e','#f57f17','#e65100','#3e2723'];
    let calendar = new FullCalendar.Calendar(calendarEl, {
        // plugins: [ 'interaction', 'dayGrid', 'timeGrid', 'list', 'resourceDayGrid', 'resourceTimeGrid' ],
        // header: {
        //     left: 'title',
        //     center: 'resourceTimeGridDay,timeGridWeek,dayGridMonth,listWeek',
        //     right: 'prev,next'
        // },
        plugins: ['dayGrid'],
        header: {
            center: 'timeGridWeek',
        },
        navLinks: true,
        editable: true,
        droppable: true,
        drop: function(arg) {
            let objEvent = $(arg.draggedEl).data('event');
            $('#id_encaixe').val(objEvent.id_encaixe);
            $('#id_servico').val(objEvent.id_servico);
            arg.draggedEl.parentNode.removeChild(arg.draggedEl);
        },
        // resources: profissionais,
        resources: [{"id":"25058310-2a54-11e9-a75a-65d659098ee9","no_profissional":"Bibiane Nogueira"},{"id":"a4d76c60-2e00-11e9-a437-adf87a2e0b47","no_profissional":"Bruna Rodrigues"},{"id":"0a724530-2ecf-11e9-ae31-a74d5ccf0f91","no_profissional":"Fernanda Rodrigues"},{"id":"ceb42420-2e01-11e9-af17-45affef7a94b","no_profissional":"Francislene Rodrigues"},{"id":"772cc9f0-2e31-11e9-b212-c5d48f9a60a3","no_profissional":"Hercules Lopes"},{"id":"0f2d45a0-2e02-11e9-aa79-ef3abdc65940","no_profissional":"Marli de Matos"},{"id":"4530f700-2e02-11e9-ae6d-ffeb6c01f7f4","no_profissional":"Marly Francisca"},{"id":"5c1609b0-312d-11e9-9337-eda96c6f264e","no_profissional":"Tatiane Rodrigues"}],
        // events: {
        //     url: '/eventos',
        //     extraParams: function() {
        //         if (profissionalSelecionado) {
        //             return {
        //                 idProfissional: getProfissionalSelecionado()
        //             };
        //         }
        //     }
        // },
        events: [{"url":"\/evento\/25d3e640-557a-11e9-a374-6d4b7a3fd85d\/editar\/","resourceId":"25058310-2a54-11e9-a75a-65d659098ee9","title":"Camilla Moreira","description":"Camilla Moreira (Alongamento - manuten\u00e7\u00e3o com Bibiane Nogueira)","start":"2019-05-02 14:30:00","end":"2019-05-02 16:00:00","id":"25d3e640-557a-11e9-a374-6d4b7a3fd85d","id_cliente":"5c4cb5c0-5579-11e9-ae7b-a5cc94fc9213","id_servico":"ff620880-2a77-11e9-8fd9-73ecf89a7a0a"},{"url":"\/evento\/52c08840-558c-11e9-ac11-5753049c80db\/editar\/","resourceId":"ceb42420-2e01-11e9-af17-45affef7a94b","title":"Willanna Livia Pinheiro","description":"Willanna Livia Pinheiro (Unha - somente M\u00e3o com Francislene Rodrigues)","start":"2019-05-04 15:30:00","end":"2019-05-04 16:30:00","id":"52c08840-558c-11e9-ac11-5753049c80db","id_cliente":"a29c60a0-481c-11e9-8dde-0346a05ff1cb","id_servico":"ff6183b0-2a77-11e9-a45e-3faef64a4b2e"}],
        locale: 'pt-BR',
        // defaultView: 'resourceTimeGridDay',
        selectable: true,
        eventLimit: true, // allow "more" link when too many events
        minTime: '08:00:00',
        maxTime: '21:00:00',
        defaultDate: '2019-05-02',
        height: 'auto',
        contentHeight: 'auto',
        // loading: false,
        // aspectRatio: 4,
        select: function(info) {
            if (info.resource && info.resource.id) {
                let dateStart = info.start;
                let horaInicial = (dateStart.getHours() < 10 ? '0' : '') + dateStart.getHours();
                let minutoInicial = (dateStart.getMinutes() < 10 ? '0' : '') + dateStart.getMinutes();
                let horaFinal = (info.end.getHours() < 10 ? '0' : '') + info.end.getHours();
                let minutoFinal = (info.end.getMinutes() < 10 ? '0' : '') + info.end.getMinutes();

                let diaTratado = getDiaTratado(dateStart);
                let mesTratado = getMesTratado(dateStart);

                $('#dt_agenda').val(diaTratado + '/' + mesTratado + '/' + dateStart.getFullYear());
                $('#dt_agenda_label').html(diaTratado + '/' + mesTratado + '/' + dateStart.getFullYear());

                $('#hr_inicial').val(horaInicial + ':' + minutoInicial).material_select();
                $('#hr_final').val(horaFinal + ':' + minutoFinal).material_select();

                // $('#id_profissional').select2('val', info.resource.id);
                $('#modal-agendamento').openModal();
            }
        },
        eventDrop: function(info) {
            alterarEvento(info);
        },
        eventResize: function(info) {
            alterarEvento(info);
        },
        eventReceive: function(info) {
            let dateStart = info.event.start;
            let horaInicial = (dateStart.getHours() < 10 ? '0' : '') + dateStart.getHours();
            let minutoInicial = (dateStart.getMinutes() < 10 ? '0' : '') + dateStart.getMinutes();
            let diaTratado = getDiaTratado(dateStart);
            let mesTratado = getMesTratado(dateStart);

            $('#dt_agenda').val(diaTratado + '/' + mesTratado + '/' + dateStart.getFullYear());
            $('#dt_agenda_label').html(diaTratado + '/' + mesTratado + '/' + dateStart.getFullYear());
            $('#hr_inicial').val(horaInicial + ':' + minutoInicial).material_select();

            let dateFinal = new Date();
            dateFinal.setHours(++horaInicial);
            let horaFinal = (dateFinal.getHours() < 10 ? '0' : '') + dateFinal.getHours();
            $('#hr_final').val(horaFinal + ':' + minutoInicial).material_select();

            // $('#id_profissional').select2('val', info.event.getResources()[0].id);
            $('.hide-on-encaixe').hide();
            $('#modal-agendamento').openModal();
        }
    });

    calendar.render();

    function alterarEvento (info)
    {
        let dateStart = info.event.start;
        let dateEnd = info.event.end;

        let mesTratado = getMesTratado(dateStart);
        let diaTratado = getDiaTratado(dateStart);
        // let dtAgenda = dateStart.getFullYear() + '-' + mesTratado + '-' + diaTratado;

        let horaInicial = (dateStart.getHours() < 10 ? '0' : '') + dateStart.getHours();
        let minutoInicial = (dateStart.getMinutes() < 10 ? '0' : '') + dateStart.getMinutes();

        let horaFinal = (dateEnd.getHours() < 10 ? '0' : '') + dateEnd.getHours();
        let minutoFinal = (dateEnd.getMinutes() < 10 ? '0' : '') + dateEnd.getMinutes();

        if (info.newResource) {
            $('#evento-drop-form #id_profissional').val(info.newResource.id);
        }
        $('#evento-drop-form #dt_agenda').val(diaTratado + '/' + mesTratado + '/' + dateStart.getFullYear());
        $('#evento-drop-form #hr_inicial').val(horaInicial + ':' + minutoInicial);
        $('#evento-drop-form #hr_final').val(horaFinal + ':' + minutoFinal);
        $('#evento-drop-form').attr('action', 'http://' + window.location.host + '/evento/' + info.event.id).submit();
    }

    function getDiaTratado(dateStart)
    {
        return (dateStart.getDate() < 10 ? '0' : '') + dateStart.getDate();
    }

    function getMesTratado(dateStart)
    {
        let mesSelecionado =  parseInt(dateStart.getMonth()) + 1;
        return (mesSelecionado < 10 ? '0' : '') + mesSelecionado
    }

    // $('select#id_cliente_cadastrado').select2({placeholder: 'Escolha o cliente'});
    // $('select#id_servico').select2({placeholder: 'Escolha o serviço'});
});
