@if ($supremeCourt->file)
    <div class="col-12 mb-4">
        <div class="row">
            <div class="col-md-12 text-left mt-2">
                <h4>Imagem de capa</h4>
            </div>
            <div class="col-md-4"
                style='background-image:url("/storage/{{ $supremeCourt->image }}");background-position:center;background-size:cover;height:400px;'>
            </div>
        </div>
    </div>
@endif



<div class="col-md-12">
    <div class="row">
    <div class="form-group col-md-6">
        <label for="title">Título</label>
        <input type="text" name="title" id="title" value="{{ isset($supremeCourt->title) ? $supremeCourt->title : '' }}"
            class="form-control border-secondary" placeholder="Título" required>
    </div>

        <div class="form-group col-md-6">
            <label for="Imagem de Capa">Imagem de Capa</label>
            <input type="file" name="image" id="image" value="{{ old('image') }}" class="form-control border-secondary"
                placeholder="Imagem de Capa">
        </div>

</div>
</div> <!-- /.col -->



<div class="col-md-12 mb-4">
    <div class="card shadow">
        <div class="card-body">
            <h5 class="card-title">Sobre o Tribunal Supremo</h5>
            <p>Digite o corpo da matéria</p>
            <!-- Create the editor container -->
            <textarea name="description" id="editor1" style="min-height:300px; min-width:100%">
       {{ isset($supremeCourt->description) ? $supremeCourt->description : '' }}
        </textarea>
        </div>
    </div>
</div>
