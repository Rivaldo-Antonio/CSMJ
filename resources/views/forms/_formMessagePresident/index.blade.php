
<div class="col-md-12 mb-4">
    <div class="card shadow">
        <div class="card-body">
            <h5 class="card-title">Mensagem do Presidente</h5>
            <p>Digite o corpo da matéria</p>
            <!-- Create the editor container -->
            <textarea name="information" id="editor1" style="min-height:300px; min-width:100%">
              {{ isset($presidents->information) ? $presidents->information : '' }}
        </textarea>
        </div>
    </div>
</div>
