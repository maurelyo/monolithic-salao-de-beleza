$(document).ready(function() {
    $('select#id_profissional_agenda').select2({placeholder: 'Escolha o profissional'}).change(function(elem) {
        profissionalSelecionado = elem.target.value;

        calendar.refetchResources();
        let objProfissional = calendar.getResourceById(profissionalSelecionado);
        calendar.getResources().map(profissional => profissional.remove());
        calendar.addResource(objProfissional);
        calendar.refetchEvents();
    });
});
