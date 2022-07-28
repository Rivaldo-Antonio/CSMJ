<!-- /.col -->
<div class="col-md-6">
    <div class="form-group">
        <label for="name">Nome Completo</label>
        <input type="text" name="name" id="name" value="{{ isset($vowel->name) ? $vowel->name : '' }}"
            class="form-control border-secondary" placeholder="Nome completo" required>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group">
        <label for="function">Função</label>
        <input type="text" name="function" id="function" value="{{ isset($vowel->function) ? $vowel->function : '' }}"
            class="form-control border-secondary" placeholder="Função" >
    </div>
</div> <!-- /.col -->
<div class="col-md-12">
    <div class="form-group">
        <label for="photo">Selecione a fotografia</label>
        <input type="file" name="photo" id="photo" value="{{ isset($vowel->photo) ? $vowel->photo : '' }}"
            class="form-control border-secondary" >
    </div>
</div> <!-- /.col -->



<div class="col-md-12 mb-4">
    <div class="card shadow">
        <div class="card-body">
            <h5 class="card-title">Sobre o Vogal</h5>
            <p>Digite o corpo da matéria</p>
            <!-- Create the editor container -->
            <textarea name="description" id="editor1" style="min-height:300px; min-width:100%">
              {{ isset($vowel->description) ? $vowel->description : '' }}
        </textarea>
        </div>
    </div>
</div>

