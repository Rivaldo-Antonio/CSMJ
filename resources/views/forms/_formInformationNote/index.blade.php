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
    <div class="form-group col-md-6">
        <label for="botao">Texto do botão</label>
        <input type="text" name="botao" id="botao" value="{{ isset($note->botao) ? $note->botao : old('botao') }}"
            class="form-control border-secondary" placeholder="Texto do botão">
    </div>
        <div class="form-group col-md-6">
            <label for="link">Carregar Arquivo</label>
            <div class="custom-file">
                <input  class="form-control border-secondary"
                    type="file" name="link" id="link" value="{{old("$note->link")}}">

            </div>
        </div>

</div>
</div> <!-- /.col -->



<div class="col-md-4">
    <div class="form-group">
        <label for="date">Date de Inserção</label>
        <input type="date" name="date" id="date" value="{{ isset($note->date) ? $note->date : old('date') }}"
            class="form-control border-secondary">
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
