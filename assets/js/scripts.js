// Função que remove um item de um array, by: Diego Fernandes 08.02.2024
function removeItemArray(lista, item) {
    let index = lista.indexOf(item);
    // At position index, remove 1 items: 
    lista.splice(index, 1);
    return lista;
}

/**
 *  Função de faz um preview do arquivo selecionado de acordo com a extensão 
 *  Extensões aceitas: pdf, png, jpg, jpeg
 */
function filePreview(input, extensao) {

    $('.result-message').css("display", "block");
    var file = $("#file_path")[0].files[0];
    //console.log(file.name);

    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            //$('#preview-photo').html('');
            if (extensao == 'pdf') {
                $('#pdf_preview').html('<embed src="' + e.target.result + '" width="100%" height="400px">');
                $('#preview-photo').css("display", "none");
            } else {
                $('#pdf_preview').css("display", "none");
                $('#preview-photo').css({
                    "background-image": "url('" + e.target.result + "')"
                });
            }
        };
        //alert(input.files[0]);
        reader.readAsDataURL(input.files[0]);
        //console.log(input.files[0].webkitRelativePath);
    }
}


//QUANDO MUDAR O PATH DO ARQUIVO PDF, NO INPUT FILE
$(document).ready(function() {
    $('#file_path').change(function() {
        $('#uploadbtn').click();
        //$('#uploadForm').val(this.files[0].mozFullPath);
        //console.log(this.files[0].mozFullPath);
        var filePath = $(this).val();
        var nomeArr = filePath.split("fakepath\\");
        //console.log(nomeArr);
        var ext_arquivo = nomeArr[1].split(".");
        //Pega a extensão real apos dar um split usando ., no caso arquivos 
        // com muitos . na string do nome
        // a Extensão sempre será o ultimo item do array
        ext_real = ext_arquivo[ext_arquivo.length - 1];
        //console.log(ext_real);

        filePreview(this, ext_arquivo[1]);
        // Seleciona o item 'selected', com a extensao do arquivo de Upload
        const text1 = ext_real.toLowerCase();
        const $select1 = document.querySelector('#source_type');
        const $options1 = Array.from($select1.options);
        const optionToSelect1 = $options1.find(item => item.value === text1);
        optionToSelect1.selected = true;
        // Auto cria o select do Output_type 
        autoSelectOutput(text1);
    });
});



function createFileURL(input) {
    var uploadedFile = document.getElementById(input).files[0];
    var reader = new FileReader();
    reader.readAsDataURL(uploadedFile);
    reader.onload = function() {
        return URL.createObjectURL(uploadedFile);
    }
}



function autoSelectOutput(ext2) {

    const extensoes = ["Selecione", "pdf", "png", "jpg", "jpeg"];
    //var ext1 = $('#source_type').val();
    var output_types = removeItemArray(extensoes, ext2);
    var select_output = $('#output_type');
    var length = $('#output_type > option').length;
    select_output.empty();

    for (i = 0; i < output_types.length; i++) {
        var option = document.createElement("option");
        if (output_types[i] != "Selecione") {
            var optionText = output_types[i].toUpperCase();
            var optionValue = output_types[i];
        } else {
            var optionText = output_types[i];
            var optionValue = '';
        }

        select_output.append(new Option(optionText, optionValue));
    }

}



$(document).ready(function() {

    if (screen.availWidth <= 768) {
        $("#converter").addClass('btn-block');
    }

    $("#source_type").on("change", function() {
        const extensoes = ["Selecione", "pdf", "png", "jpg", "jpeg"];
        var ext1 = $(this).val();
        var output_types = removeItemArray(extensoes, ext1);
        var select_output = $('#output_type');
        var length = $('#output_type > option').length;
        select_output.empty();

        for (i = 0; i < output_types.length; i++) {
            var option = document.createElement("option");
            if (output_types[i] != "Selecione") {
                var optionText = output_types[i].toUpperCase();
                var optionValue = output_types[i];
            } else {
                var optionText = output_types[i];
                var optionValue = '';
            }
            select_output.append(new Option(optionText, optionValue));
        }
    });

});


$('#file_path').on('change', function() {
    var filePath = $(this).val();
    var nomeArr = filePath.split("fakepath\\");
    //var nome_arquivo = nomeArr[1].split(".");
    //$("#nome_arquivo").val(nome_arquivo[0]);
    $("#nome_arquivo").val(nomeArr[1]);
});
/* $(document).ready(function() {


    $("#upload_icon").click(function() {
        $('input[type="file"]').trigger('click');
    });

    $('input[type="file"]').on('change', function() {
        var val = $(this).val();
        $(this).siblings('span.name').text(val);
    });

});
 */
/* $(".element").click(function() {
    setTimeout(function() {
        $("#upload_icon").trigger('click');
    }, 200);
}); */

$("#upload_icon").click(function() {
    setTimeout(function() {
        $('input[type="file"]').trigger('click');
        //$('input[type="file"]').click();
    }, 100);
});

$('input[type="file"]').on('change', function() {
    var val = $(this).val();
    var nomeArr = val.split("fakepath\\");
    $(this).siblings('span.name').text(nomeArr[1]);
});






function converte_arquivos(opt) {
    if (opt == 1) {
        $("#btn-converter").html('Convertendo &nbsp;&nbsp;<i class="fa fa-spinner fa-spin" id="submitLoading"></i>');
    } else {
        $("#btn-converter").html('Converter &nbsp;&nbsp;<i class="fa fa-arrow-right" id="submitArrow"></i>');
    }
}

/* function converte_arquivos_antiga() {
    $("#btn-converter").html('Convertendo &nbsp;&nbsp;<i class="fa fa-spinner fa-spin" id="submitLoading"></i>');

    setTimeout(function() {
        $("#btn-converter").html('Converter &nbsp;&nbsp;<i class="fa fa-arrow-right" id="submitArrow"></i>');
    }, 4300);
} */


function createOutputFileURL(input) {
    var uploadedFile = document.getElementById(input).files[0];
    var reader = new FileReader();
    reader.readAsDataURL(uploadedFile);
    reader.onload = function() {
        return URL.createObjectURL(uploadedFile);
    }
}


function outputPreview(output_file, output_file_path) {

    //alert(output_file + ' - ' + extensao);
    var nome_output = '<p>Arquivo: ' + output_file + '</p>';
    $('#convert_preview').html(nome_output + '<br><a href="' + output_file_path + '" target="_blank" class="download-link">Download File</a>');

}

$(document).ready(function() {
    $(".converter_arquivo").click(function(e) {
        /* e.preventDefault();
        let formData = $('#convertFiles').serialize();
        alert(formData);
        exit(); */
        var formArray = $("#convertFiles").serializeArray();
        $.each(formArray, function(i, field) {
            switch (field.name) {
                case 'nome_arquivo':
                    var campo_faltante = 'Selecione um arquivo primeiro para converter!';
                    break;
                case 'source_type':
                    var campo_faltante = 'Selecione qual tipo de arquivo vai converter!';
                    break;
                case 'output_type':
                    var campo_faltante = 'Selecione para qual Tipo vai converter!';
                    break;
                default:
                    var campo_faltante = 'default';
            }
            if (field.value == '') {
                alert('Erro: ' + campo_faltante);
                exit();
            }
            console.log(field.name + " : " + field.value);
        });

        converte_arquivos(1);
        e.preventDefault();
        let formData = $('#convertFiles').serialize();

        $.ajax({
            url: 'ajax-converter.php',
            type: 'post',
            data: formData,
            success: function(response) {
                if ($.trim(response) == 'sucesso') {
                    Swal.fire({
                            title: '',
                            text: "Arquivo convertido com sucesso!",
                            icon: 'success',
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'OK'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                converte_arquivos(0);
                                var nome_full = $('#nome_arquivo').val();
                                var arrArquivo = nome_full.split('.');
                                var output_type = $('#output_type').val();
                                var output_file_name = arrArquivo[0] + '.' + output_type;
                                var output_file_path = 'output/' + arrArquivo[0] + '.' + output_type;

                                outputPreview(output_file_name, output_file_path);
                            }
                        })
                        //$('#delete_selecionados').modal('toggle');
                } else {
                    converte_arquivos(0);
                    Swal.fire({
                        title: '',
                        text: "Erro ao converter arquivo." + response,
                        icon: 'error',
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'OK'
                    })
                }
            }
        });
    });
});

function changeIcon(x, arrgs) {
    if (arrgs == 1) {
        x.style.color = "#fff";
        $('#submitArrow').css("color", "#e6a100");
    } else {
        x.style.color = "#c1c1c1";
        $('#submitArrow').css("color", "#fff");
    }

}