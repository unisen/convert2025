<div class="modal fade" id="modalUploadFiles" tabindex="-1" role="dialog" aria-labelledby="modalUploadFiles">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content b-0">
            <div class="modal-header r-0 bg-primary">
                <h6 class="modal-title text-white" id="exampleModalLabel">Enviando Arquivo</h6>
                <button type="button" class="btn btn-default" id="btnclose" data-dismiss="modal">Fechar</button>
            </div>

            <!-- <form role="form" id="dados_bancarios_associado" name="dados_bancarios_associado" method="POST" enctype="multipart/form-data" class="form-horizontal">
                <input type="hidden" name="cpf_user_cadastrante" id="cpf_user_cadastrante" value=""> -->
            <div class="modal-body no-p no-b">

               
                    <div class="upload-div">
                        <h4>Fazendo Download</h4>

                        <!-- File upload form -->
                        <!-- <form id="uploadForm" enctype="multipart/form-data">
                            <label>Abrir:</label>
                            <input type="file" name="file" id="fileInput">
                            <input type="submit" name="submit" value="UPLOAD">
                        </form> -->
                        <div id="uploadGift">
                            <img src="assets/images/loading.gif"/>
                        </div>
                        <!-- Progress bar -->
                        <div class="progress">
                            <div class="progress-bar"></div>
                        </div>
                        

                        <!-- Display upload status -->
                        <div id="uploadStatus"></div>
                    </div>
               
            </div>

            <div class="modal-footer">
                <!-- <div class="form-row row clearfix">
                    <button class="btn btn-success pull-left" type="button" onclick="atualizar_dados_bancarios()">Salvar</button>

                </div> -->
                <!-- </form> -->
            </div>
        </div>
    </div>
</div>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<!-- 
<script>
$(document).ready(function() {
 
    $("#modalUploadContratos").on('show.bs.modal', function() {

        //$("#modalEditarCadastrante").modal('hide');
    });

    $("#modalUploadContratos").on('hide.bs.modal', function() {

        /* setTimeout(function() {
            $("#modalEditarCadastrante").modal('show');
        }, 100); */

    });

});
</script> -->

<script>
$(document).ready(function() {
    // File upload via Ajax
    $("#convertFiles").on('change', function(e) {
        e.preventDefault();
        $.ajax({
            xhr: function() {
                var xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener("progress", function(evt) {
                    if (evt.lengthComputable) {
                        var percentComplete = ((evt.loaded / evt.total) * 100);
                        $(".progress-bar").width(percentComplete + '%');
                        $(".progress-bar").html(percentComplete + '%');
                    }
                }, false);
                return xhr;
            },
            type: 'POST',
            url: 'upload-progress.php',
            data: new FormData(this),
            contentType: false,
            cache: false,
            processData: false,
            beforeSend: function() {
                $(".progress-bar").width('0%');
                //$('#uploadStatus').html('<img src="assets/images/loading.gif"/>');
            },
            error: function() {
                $('#uploadStatus').html(
                    '<p style="color:#EA4335;">Upload do arquivo falhou, porfavor tente novamente.</p>'
                    );
            },
            success: function(resp) {
                if (resp == 'ok') {
                    //$('#uploadPDF')[0].reset();
                    $('#uploadStatus').html('<p style="color:#28A74B;">O arquivo foi enviado com sucesso!</p>');
                    //$('#closeModalUp').click();
                    setTimeout(function() {
                            //scroll_to_top();
                            $('#btnclose').click();
                       }, 20);
                
                    } else if (resp == 'err') {
                    $('#uploadStatus').html(
                        '<p style="color:#EA4335;">Porfavor selecione um tipo de arquivo entre: pdf, png, jpg ou jpeg.</p>'
                        );
                        setTimeout(function() {
                            //scroll_to_top();
                            $('#btnclose').click();
                       }, 20);
                }
            }
        });
    });

    // File type validation
    $("#file_path").change(function() {
        var allowedTypes = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg'];
        var file = this.files[0];
        var fileType = file.type;
        if (!allowedTypes.includes(fileType)) {
            alert('Selecione um arquivo válido (PDF/PNG/JPG/JPEG).');
            $("#file_path").val('');
            setTimeout(function() {
                            //scroll_to_top();
                            $('#btnclose').click();
                       }, 20);

            return false;
        }
    });
});


</script>

