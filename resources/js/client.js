$(function() {

    const tableId = '#clientsTable';
    if ($(tableId).length) {
        if ($.fn.dataTable.isDataTable(tableId)) {
            $(tableId).DataTable().destroy();
        }
    }
    $(tableId).DataTable();

    const cadastroModal = document.getElementById('modal-form-cadastro');
    const formCadastro = $('#form-cadastro');

    if (cadastroModal) {
        cadastroModal.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;
            formCadastro[0].reset();
            const id_client = button.getAttribute('data-id') ?? '';
            if (id_client) {
                $.ajax(
                    {
                        url: `/client/${id_client}`,
                        method: 'GET',
                        success: function(data) {
                            formCadastro[0].reset();
                            formCadastro.find('input[name="id"]').val(data.id);
                            formCadastro.find('input[name="nome"]').val(data.nome);
                            formCadastro.find('input[name="cpf"]').val(data.cpf);
                            formCadastro.find('input[name="email"]').val(data.email);
                            formCadastro.find('input[name="telefone"]').val(data.telefone);
                            formCadastro.find('input[name="data_nascimento"]').val(data.data_nascimento);
                            formCadastro.find('select[name="genero"]').val(data.genero);
                            formCadastro.find('select[name="situacao"]').val(data.situacao);
                        }
                    }
                );
            }
        });
        cadastroModal.addEventListener('hide.bs.modal', event => {
            formCadastro[0].reset();
            formCadastro.find('input[name="id"]').val('');
        });
    }

    $('#salvar-form').on('click', function() {
        $(formCadastro).submit();
    });

    $(formCadastro).on('submit', function(event) {
        event.preventDefault();

        const id_client = formCadastro.find('input[name="id"]').val();
        const url = id_client ? `/client/${id_client}` : '/client/';
        const method = id_client ? 'PUT' : 'POST';
        const formData = formCadastro.serialize();
        
        $.ajax(
            {
                url: url,
                method: method,
                data: formData,
                success: function() {
                    location.reload();
                }
            }
        );
    });

});
