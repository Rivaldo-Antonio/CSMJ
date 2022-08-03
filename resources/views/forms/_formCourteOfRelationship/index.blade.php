<div class="col-md-12">
    <div class="row">
    <div class="form-group col-md-12">
        <label for="title">Título</label>
        <input type="text" name="title" id="title" value="{{ isset($courteOfRelationship->title) ? $courteOfRelationship->title : '' }}"
            class="form-control border-secondary" placeholder="Título" required>
    </div>

</div>
</div> <!-- /.col -->



<div class="col-md-12 mb-4">
    <div class="card shadow">
        <div class="card-body">
            <h5 class="card-title">Sobre o Tribunal da Relação</h5>
            <p>Digite o corpo da matéria</p>
            <!-- Create the editor container -->
            <textarea name="description" id="editor1" style="min-height:300px; min-width:100%">
       {{ isset($courteOfRelationship->description) ? $courteOfRelationship->description : '' }}
        </textarea>
        </div>
    </div>
</div>
