<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="Description" content="Enter your description here" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/upload-progress.css">
    <title>Conversor</title>
</head>

<body>
    <div class="jumbotron jumbotron-fluid">
        <div class="container" id="form-convert"> 
            <h1 class="display-3">Conversor</h1>
            
            <p class="lead">Adicione o arquivo abaixo: </p>
            <span class="lead-span">Extensões aceitas: pdf, png, jpg e jpeg.</span>
            <br>
            <hr class="my-2">
            <br>
            <form action="" method="POST" id="convertFiles" name="convertFiles" enctype="multipart/form-data">

                <input type="hidden" name="action" value="converter"/>

                <div class="form-row">

                    <div class="col-md-5">
                        <div class="form-group element">
                        <i class="fa fa-folder" id="upload_icon"></i><span class="name"> Selecionar arquivo</span>
                            <input id="file_path" class="form-control" type="file" name="file">
                        </div>
                    </div>

                    <div class="col-md-7">
                        <div class="form-group row" style="margin: 5px;">
                            <label for="source_type" class="col-sm-1 col-form-label"><b>De:</b></label>
                            <div class="col-sm-3">
                                <select id="source_type" class="form-control" name="source_type"
                                    onchange="//sourceSelection()">
                                    <option value="">Selecione</option>
                                    <option value="pdf">PDF</option>
                                    <option value="png">PNG</option>
                                    <option value="jpg">JPG</option>
                                    <option value="jpeg">JPEG</option>
                                </select>
                            </div>
                            <label for="output_type" class="col-sm-1 col-form-label"><b>Para</b> </label>
                            <div class="col-sm-3">
                                <select id="output_type" class="form-control" name="output_type">
                                    <option value="">Selecione</option>
                                </select>
                            </div>
                            <div class="col-sm-4">
                                <button type="button" class="btn btn-primary btn-block converter_arquivo" id="btn-converter" onclick="//converte_arquivos()" onmouseover="changeIcon(this,1)"  onmouseout="changeIcon(this,0)"><span>Converter</span>
                                    &nbsp;&nbsp;<i class="fa fa-arrow-right" id="submitArrow"></i></button>
                                    
                            </div>
                        </div>
                    </div>

                </div>

                <input type="hidden" name="nome_arquivo" id="nome_arquivo" value="">

            </form>

        </div>
    </div>

    <div class='result-message'>

        <div class="row">
            <div class="col-sm-6">
                <div id="source_preview">
                    <div id="pdf_preview"></div>
                    <div id="preview-photo"></div>
                </div>
            </div>

            <div class="col-sm-6">
                <div id="convert_preview">


                </div>
            </div>
        </div>

    </div>


    <button type="button" id="uploadbtn" class="btn btn-info" data-toggle="modal" data-target="#modalUploadFiles"><i
            class="fa fa-file-pdf-o"></i></button>

    <?php include("modalUploadFiles.php"); ?>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.1/umd/popper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/js/bootstrap.min.js"></script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>

    <script src="assets/js/sweetalert2@9.js"></script>

    <script type="text/javascript" src="assets/js/scripts.js?<?php echo time(); ?>"></script>

   
</body>

</html>