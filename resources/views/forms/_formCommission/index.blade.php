@isset($commission)


    <div class="col-12 col-lg-12">
        <div class="row align-items-center my-4">
            <div class="col">
                <h2 class="page-title">Documento Actual</h2>
            </div>

        </div>
        <div class="card-deck mb-4">

            <div class="card border-0 bg-transparent">
                @if (isset($commission->file))
                <iframe src="/storage/{{$commission->file}}" width="600" height="300" style="border: none;"></iframe>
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
            <label for="name">Nome do arquivo</label>
            <input type="text" name="name" id="name" value="{{ isset($commission->name) ? $commission->name : old('name') }}"
                class="form-control border-secondary" placeholder="Nome" required>
        </div>


    <div class="form-group col-md-6">
            <label for="file">Carregar Arquivo</label>
            <div class="custom-file">
                <input  class="form-control border-secondary"
                    type="file" name="file" id="file" >

            </div>
        </div>

    </div>
</div> <!-- /.col -->






