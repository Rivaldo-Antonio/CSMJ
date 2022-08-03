@isset($courtsOfRelationshipImage)


    <div class="col-12 col-lg-12">
        <div class="row align-items-center my-4">
            <div class="col">
                <h2 class="page-title">Imagem Actual</h2>
            </div>

        </div>
        <div class="card-deck mb-4">

            <div class="card border-0 bg-transparent">
                <div class="card-img-top img-fluid rounded"
                    style='background-image:url("/storage/{{ $courtsOfRelationshipImage->image }}");background-position:center;background-size:cover;height:400px;'>
                </div>

            </div> <!-- .card -->


        </div> <!-- .card-deck -->
    </div>
@endisset


<div class="col-md-12">
    <div class="form-group">
        <label for="image">Selecione a Imagem</label>
        <input type="file" class="form-control" name="image" id="image">
    </div>
</div> <!-- /.col -->


