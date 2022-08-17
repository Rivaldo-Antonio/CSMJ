<div class="col-md-6">
    <div class="form-group">
        <label for="title">Título</label>
        <input type="text" name="title" id="title" value="{{ isset($document->title) ? $document->title : '' }}"
            class="form-control border-secondary" placeholder="Título" required>
    </div>
</div> <!-- /.col -->



    <div class="col-md-6">
        <div class="form-group">
        <label for="category">Categoria</label>
        <select class="form-control border-secondary" type="text"  name="category" id="category"class="" required>

         @if(isset($document->category))
        <option value="{{ $document->category }}" class="text-white h6 bg-primary text-white" selected>
            {{ $document->category }}

        </option>
         @else
            <option disabled selected value="">Selecione uma Categoria</option>

        @isset($category)
            @foreach ($category as $item)
            <option value="{{$item->category}}">{{$item->category}}</option>
            @endforeach
        @endisset

         @endif

</select>



</div>
</div> <!-- /.col -->


<div class="col-md-12">
    <div class="form-group">
        <label for="file">Anexo</label>
        <input type="file" name="file" id="file" value="{{ old('file') }}" class="form-control border-secondary">
    </div>
</div>
