<!-- /.col -->
<div class="col-md-4">
    <div class="form-group">
        <label for="name">Nome Completo</label>
        <input type="text" name="name" id="name" value="{{ isset($member->name) ? $member->name : '' }}"
            class="form-control border-secondary" placeholder="Nome completo" required>
    </div>
</div>
<div class="col-md-4">
    <div class="form-group">
        <label for="function">Função</label>
        <input type="text" name="function" id="function" value="{{ isset($member->function) ? $member->function : '' }}"
            class="form-control border-secondary" placeholder="Função" >
    </div>
</div> <!-- /.col -->
<div class="col-md-4">
    <div class="form-group">
        <label for="photo">Selecione o ficheiro</label>
        <input type="file" name="photo" id="photo" value="{{ isset($member->photo) ? $member->photo : '' }}"
            class="form-control border-secondary" >
    </div>
</div> <!-- /.col -->
