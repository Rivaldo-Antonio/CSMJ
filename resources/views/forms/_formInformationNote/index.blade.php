@isset($note)


    <div class="col-12 col-lg-12">
        <div class="row align-items-center my-4">
            <div class="col">
                <h2 class="page-title">Documento Actual</h2>
            </div>

        </div>
        <div class="card-deck mb-4">

            <div class="card border-0 bg-transparent">
                @if (isset($note->link))
                <iframe src="/storage/{{$note->link}}" width="600" height="300" style="border: none;"></iframe>
                @else
<p class="text-center">Não existe arquivo disponível.</p>
                @endif


            </div> <!-- .card -->


        </div> <!-- .card-deck -->
    </div>
@endisset



<div class="col-md-12">
<div class="row">
        <div class="form-group col-md-12">
            <label for="link">Carregar Arquivo</label>
            <div class="custom-file">
                <input  class="form-control border-secondary"
                    type="file" name="link" id="link">

            </div>
        </div>

</div>
</div> <!-- /.col -->






<div class="col-md-12 mb-4">
    <div class="card shadow">
        <div class="card-body">
            <h5 class="card-title">Corpo da Matéria</h5>
            <p>Digite o corpo da matéria</p>
            <!-- Create the editor container -->
            <textarea name="text" id="editor" style="min-height:300px; min-width:100%" >
                {{ isset($note->text) ? $note->text : old('text')}}
            </textarea>
        </div>
    </div>
</div>
