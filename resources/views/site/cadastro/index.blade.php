@extends('layouts.merge.site')
@section('titulo', 'Cadastro')
@section('content')

<main>
    <div class="slider-area">
        <div class="slider-height2 slider-bg6 hero-overly02 d-flex align-items-center">
            <div class="container">
                <div class="row">
                    <div class="col-xl-5 col-lg-6 col-md-8">
                        <div class="hero-caption hero-caption2">
                            <h2>Cadastro</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="contact-section">
        <div class="container">

            {{-- Conteúdo do formulário --}}
            <div id="cadastroForm">
                <form class="form-contact contact_form" method="post" action="{{ route('site.cadastro.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <input class="form-control border-secondary" name="nome" id="nome" type="text" placeholder="Nome" required/>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <input class="form-control border-secondary" name="sobrenome" id="sobrenome" type="text" placeholder="Sobrenome" required/>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <input class="form-control border-secondary" name="email" id="email" type="text" placeholder="Email" required/>
                            </div>

                        </div>




                        <div class="col-lg-6">
    <div class="form-group">
        <select name="provincia_id" id="provincia" class="form-control border-secondary" required>
            <option value="">Selecione uma Província</option>
            @foreach($provincias as $prov)
                <option value="{{ $prov->id }}">{{ $prov->nome }}</option>
            @endforeach
        </select>
    </div>
</div>



<div class="col-lg-6">
    <div class="form-group">
        <select name="comarca_id" id="comarca" class="form-control border-secondary" required>
            <option value="">Selecione uma Comarca</option>
            
        </select>
    </div>
</div>



                        {{-- Arquivos --}}
                        @foreach(['bilhete' => 'Bilhete de Identidade', 'certificado' => 'Certificado', 'requerimento' => 'Requerimento'] as $name => $label)
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-label">{{ $label }}</label>
                                    <input class="form-control border-secondary" name="{{ $name }}" id="{{ $name }}" type="file" required/>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="form-group mt-3">
                        <button type="submit" class="button button-contactForm boxed-btn">Cadastrar</button>
                    </div>
                </form>
            </div>

            {{-- Mensagem de fechamento --}}
            <div id="candidaturaFechada" class="alert alert-warning text-center" style="display:none;">
                <h3>Candidatura fechada</h3>
                <p>Voltaremos amanhã às 8h00</p>
            </div>

        </div>
    </section>
</main>


<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function myFunction() {
  var x = document.getElementById("mySelect").value;
  document.getElementById("demo").innerHTML = "You selected: " + x;
}
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const provinciaSelect = document.getElementById('provincia');
    const comarcaSelect = document.getElementById('comarca');


    provinciaSelect.addEventListener('change', function () {
        const provinciaId = this.value;

        // Limpa opções
        comarcaSelect.innerHTML = '<option value="">Selecione uma Comarca</option>';
        if (!provinciaId) return;

        // Monta a URL dinamicamente usando o baseURL do Laravel
        const baseURL = "{{ url('/') }}"; // vai gerar http://localhost:8000
       const url = `${baseURL}/provincias/${provinciaId}/comarcas`;


        fetch(url)
            .then(response => {
                if (!response.ok) throw new Error('Erro ao buscar comarcas');
                return response.json();
            })
            .then(data => {
                data.sort((a, b) => a.nome.localeCompare(b.nome));
                data.forEach(comarca => {
                    const option = document.createElement('option');
                    option.value = comarca.id;
                    option.text = comarca.nome;
                    comarcaSelect.appendChild(option);
                });
            })
            .catch(error => console.error('Erro ao carregar comarcas:', error));
    });
});

</script>



<script>

document.addEventListener('DOMContentLoaded', function () {

    // Função para atualizar visibilidade do formulário
    function atualizarVisibilidade() {
        let now = new Date();
        let hora = now.getHours();
        let minutos = now.getMinutes();

        // Se hora >= 15 ou hora < 8 => mostrar mensagem
        if(hora >= 15 || hora < 8){
            document.getElementById('cadastroForm').style.display = 'none';
            document.getElementById('candidaturaFechada').style.display = 'block';
        } else {
            document.getElementById('cadastroForm').style.display = 'block';
            document.getElementById('candidaturaFechada').style.display = 'none';
        }
    }

    // Atualiza ao carregar
    atualizarVisibilidade();

    // Atualiza a cada minuto, para não precisar recarregar a página
    setInterval(atualizarVisibilidade, 60000);

    // SweetAlert2
    @if(session('success'))
        Swal.fire({
            title: "Sucesso!",
            text: {!! json_encode(session('success')) !!},
            icon: "success",
            confirmButtonColor: '#28a745',
            draggable: true,
            timer: 5000
        });
    @endif

    @if(session('error'))
        Swal.fire({
            title: "Ops!",
            text: {!! json_encode(session('error')) !!},
            icon: "error",
            confirmButtonColor: '#dc3545',
            draggable: true
        });
    @endif

    @if($errors->any())
        let errorMessages = '';
        @foreach ($errors->all() as $error)
            errorMessages += {!! json_encode($error) !!} + "\n";
        @endforeach

        Swal.fire({
            title: "Ops!",
            text: errorMessages,
            icon: "error",
            confirmButtonColor: '#dc3545',
            draggable: true
        });
    @endif
});
</script>


@endsection
