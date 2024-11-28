
<section class=" d-flex justify-content-center align-items-center py-4" style="height: 100vh; background-color: #8bc34a">
    
<p class="fs-4 fw-bold px-4 py-4 position-absolute top-0 start-0"><a class="barra-footer " href="" >VOLTAR</a></p>
    
    <div class="w-50 m-auto bg-light p-4 col-8 col-md-6" >
        <form action="/enviar-contato" method="POST" >

            <h1 class=" fw-bold text-style fs-2  text-center" style="color: #218838;">Formulário de Contato</h1>

            <!-- Nome -->
            <div class="mb-3 form-floating mt-4">
                <input type="text" class="form-control" id="nome" name="nome" placeholder="Seu nome" required>
                <label class="text-style fs-5" for="nome">Nome Completo</label>
            </div>

            <!-- Email -->
            <div class="mb-3 form-floating">
                <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required>
                <label class="text-style fs-5" for="email">Endereço de E-mail</label>
            </div>

            <!-- Mensagem -->
            <div class="mb-3 form-floating">
                <textarea class="form-control" id="mensagem" name="mensagem" placeholder="Escreva sua mensagem aqui" style="height: 150px;" required></textarea>
                <label class="text-style fs-5" for="mensagem">Mensagem</label>
            </div>

            <!-- Botão -->
            <button type="submit" class="btn btn-success w-100 py-2">Enviar</button>
        </form>
</div>
</section>
