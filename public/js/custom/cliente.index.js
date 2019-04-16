$( document ).ready(function() {
    $('.pointer').on('click', (event) => {
        let idCliente = $(event.target.closest('.pointer')).data('id');
        if (idCliente) {
            window.location.href = '/cliente/' + idCliente + '/dashboard';
        }
    }).on('click', 'td:last-child', (e) => {
        e.stopPropagation()
    })
});