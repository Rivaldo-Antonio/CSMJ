@if ($executiveSecretary->file)
    <div class="col-12 mb-4">
        <div class="row">
            <div class="col-md-12 text-left mt-2">
                <h4>Foto do Secretário Executivo</h4>
            </div>
            <div class="col-md-4"
                style='background-image:url("/storage/{{ $executiveSecretary->file }}");background-position:center;background-size:cover;height:400px;'>
            </div>
        </div>
    </div>
@endif



<div class="col-md-12">
    <div class="row">
    <div class="form-group col-md-6">
        <label for="title">Nome do Secretário Executivo</label>
        <input type="text" name="title" id="title" value="{{ isset($executiveSecretary->title) ? $executiveSecretary->title : '' }}"
            class="form-control border-secondary" placeholder="Nome" required>
    </div>

        <div class="form-group col-md-6">
            <label for="file">Imagem do Secretário Executivo</label>
            <input type="file" name="file" id="file" value="{{ old('file') }}" class="form-control border-secondary"
                placeholder="Titulo">
        </div>

</div>
</div> <!-- /.col -->



<div class="col-md-12 mb-4">
    <div class="card shadow">
        <div class="card-body">
            <h5 class="card-title">Sobre o Secretário Executivo</h5>
            <p>Digite o corpo da matéria</p>
            <!-- Create the editor container -->
            <textarea name="information" id="editor1" style="min-height:300px; min-width:100%">
       {{ isset($executiveSecretary->information) ? $executiveSecretary->information : '' }}
        </textarea>
        </div>
    </div>
</div>


