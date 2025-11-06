<footer>
	<div class="container">
		<div class="row">

			<div class="col-12 col-sm-4 col-lg-2 mb-3 mb-sm-0 d-flex justify-content-center">
				<a href="" class="logo">
					<img src="{{asset('assets/img/logo.svg')}}" alt="">
				</a>
			</div>

			<div class="col-12 col-sm-8 col-lg-8">
				<div class="menu-footer">
					<ul>
						<li>
							<a href="#" data-target="modal_privacy">Termos e aviso de privacidade</a>
						</li>
						<li>
							<a href="#" data-target="modal_feedback">Enviar feedback</a>
						</li>
						<li> 
							<a href="#" data-target="modal_contact">Fale Conosco</a>
						</li>
					</ul>
				</div>
			</div>

			<div class="w-100 col-auto col-lg-2 d-flex align-items-sm-end justify-sm-content-end mt-3">
				<a href="https://dvelopers.com.br" class="text-decoration-none">
					<div class="logo-dvelopers">
						<span>desenvolvido por</span>
						<img src="{{asset('assets/img/dvelopers.svg')}}" alt="">
					</div>
				</a>
			</div>
		</div>

		<div id="modals-container"></div>
	</div>
</footer>


<div id="modal_privacy"
	tabindex="-1"
	aria-labelledby="exampleModalLabel"
	aria-hidden="true"
	class="position-fixed modal-overlay d-none">

  <section class="position-relative px-5 py-4 modal-style">

		<div class='row align-items-center'>

			<p class="col-11 m-0 modal-title">Termos de Privacidade</p>

			<div class='col-1 text-end'>
				<i
					class="icon-x-close modal-close"
					id="privacy"></i>
			</div>
		</div>

		<div class='row align-items-center mt-4'>

      <div class="col-12 mt-4 modal-title">
        <p><strong>1. Introdução</strong></p>
        <p>
          O Beeflix se compromete a proteger a privacidade de seus usuários. Este Termo de Privacidade descreve como coletamos, utilizamos, compartilhamos e protegemos as informações pessoais que você nos fornece ao utilizar nossos serviços. Ao acessar e utilizar o Beeflix, você concorda com os termos deste documento.
        </p>

        <p><strong>2. Coleta de Informações</strong></p>
        <p>Coletamos as seguintes informações:</p>
        <ul>
          <li>Informações de cadastro: Nome, e-mail, senha e data de nascimento.</li>
          <li>Informações de pagamento: Se você optar por um plano pago, coletamos informações de pagamento seguras.</li>
          <li>Informações de uso: Histórico de visualização, dispositivos utilizados, endereço IP e informações sobre sua interação com o serviço.</li>
          <li>Informações de localização: Podemos coletar informações sobre sua localização geográfica para personalizar o conteúdo.</li>
        </ul>

        <p><strong>3. Uso das Informações</strong></p>
        <p>Utilizamos as informações coletadas para:</p>
        <ul>
          <li>Personalizar sua experiência: Recomendamos filmes e séries com base em seu histórico de visualização.</li>
          <li>Fornecer suporte técnico: Respondemos a suas dúvidas e resolvemos problemas.</li>
          <li>Enviar comunicações: Enviamos e-mails com novidades, promoções e informações importantes sobre o serviço.</li>
          <li>Melhorar nossos serviços: Analisamos os dados para aprimorar a plataforma e oferecer uma experiência cada vez melhor.</li>
          <li>Cumprir obrigações legais: Podemos compartilhar seus dados com autoridades competentes em caso de exigência legal.</li>
        </ul>

        <p><strong>4. Compartilhamento de Informações</strong></p>
        <p>Podemos compartilhar suas informações com:</p>
        <ul>
          <li>Prestadores de serviços: Empresas que nos auxiliam na prestação de serviços, como hospedagem de dados e processamento de pagamentos.</li>
          <li>Parceiros de negócios: Em casos específicos, podemos compartilhar informações com parceiros para oferecer promoções e serviços exclusivos.</li>
          <li>Autoridades competentes: Caso seja exigido por lei ou para proteger nossos direitos.</li>
        </ul>

        <p><strong>5. Segurança das Informações</strong></p>
        <p>
          Implementamos medidas de segurança técnicas e administrativas para proteger suas informações pessoais contra acesso não autorizado, divulgação, alteração ou destruição.
        </p>

        <p><strong>6. Seus Direitos</strong></p>
        <p>Você tem o direito de:</p>
        <ul>
          <li>Acessar suas informações pessoais.</li>
          <li>Corrigir informações incorretas.</li>
          <li>Excluir suas informações.</li>
          <li>Opor-se ao tratamento de seus dados.</li>
          <li>Solicitar a portabilidade de seus dados.</li>
        </ul>

        <p><strong>7. Alterações neste Termo</strong></p>
        <p>
          Podemos atualizar este Termo de Privacidade periodicamente. As alterações serão publicadas em nosso site.
        </p>

        <p><strong>8. Contato</strong></p>
        <p>
          Para entrar em contato conosco sobre este Termo de Privacidade, envie um e-mail para:
          <a href="mailto:contato@beeflix.com.br">contato@beeflix.com.br</a>
        </p>
      </div>
    </div>
  </section>
</div>


<!-- MODAL FeedBAck -->
<div id="modal_feedback"
	tabindex="-1"
	aria-labelledby="exampleModalLabel"
	aria-hidden="true"
	class="position-fixed modal-overlay d-none">
	<section
		class="position-relative px-5 py-4 modal-style">

		<div class="row align-items-center">
			<p class="col-11 m-0 modal-title">Enviar Feedback</p>

			<div class="col-1 text-end">
				<i
					class="icon-x-close modal-close"></i>
			</div>
		</div>

		<!-- Formulario -->
		<form action="{{route('formulario.feedback_store')}}" method="POST" id="formStore" enctype="multipart/form-data" class="row align-items-start justify-content-center pt-4">
			@csrf
			<div class="col-sm-6 col-12">

				<div class="row align-items-center justify-content-center">

					<div class="col-12 mt-3">

						<label for="name" class="input-title">Nome</label>

						<div class="clear-input-container">
							<input
								class="clear-input"
								type="text"
								name="name"
								id="name"
								value="" required />
						</div>
					</div>

					<div class="col-12 mt-3">

						<label for="email" class="input-title">Email</label>

						<div class="clear-input-container">
							<input
								class="clear-input"
								type="email"
								name="email"
								id="email"
								value="" required />
						</div>
					</div>

					<div class="col-12 mt-3">
						<label for="nota" class="input-title">
							Nota
						</label>

						<div class="clear-input-container">
							<input
								class="clear-input"
								type="number"
								name="rating"
								id="rating"
								value="1"
								min="1"
								max="5"
								step="1" required />
						</div>
					</div>
				</div>
			</div>

			<div class="col-sm-6 col-12">
				<div class="row align-items-center justify-content-center">
					<div class="col-12 mt-3">

						<label for="message" class="input-title">Conte-nos sua opinião</label>

						<textarea
							class="clear-textarea input-lg-height"
							name="comment"
							id="comment"
							value="" required></textarea>
					</div>

					<div class="col-12 mt-3">
						<button
							class="red-btn "
							type="submit">
							Enviar
						</button>
					</div>
				</div>
			</div>
		</form>
	</section>
</div>


<!-- MODAL Contact -->
<div
	id="modal_contact"
	tabindex="-1"
	aria-labelledby="exampleModalLabel"
	aria-hidden="true"
	class="position-fixed modal-overlay d-none">
	<section
		class="position-relative px-5 py-4 modal-style">

		<div class='row align-items-center'>

			<p class="col-11 m-0 modal-title">Fale Conosco</p>

			<div class='col-1 text-end'>
				<i
					class="icon-x-close modal-close"></i>
			</div>
		</div>

		<!-- FOrmulario -->
		<form action="{{route('formulario.contact_store')}}" id="formStore2" method="POST" class='row align-items-start justify-content-center pt-4'>
			@csrf
			<div class='col-sm-6 col-12'>
				<div class="row align-items-center justify-content-center">

					<div class='col-12 mt-3'>

						<label for='name' class="input-title">Nome</label>

						<div class='clear-input-container'>
							<input
								class="clear-input"
								type='text'
								name='name'
								id='name'
								value="" required />
						</div>
					</div>

					<div class='col-12 mt-3'>

						<label for='email' class="input-title">Email</label>

						<div class='clear-input-container'>
							<input
								class="clear-input"
								type='email'
								name='email'
								id='email'
								value="" required />
						</div>
					</div>

					<div class='col-12 mt-3'>

						<label for='phone' class="input-title">Telefone</label>

						<div class='clear-input-container'>
							<!-- LIB DE TELEFONES MUNDIAIS -->
							<!-- <PhoneInput -->
							<input
								class="clear-input phoneMask"
								type='text'
								id='phone'
								name='phone'
								value="" required />
						</div>
					</div>
				</div>
			</div>

			<div class='col-sm-6 col-12'>
				<div class="row align-items-center justify-content-center">

					<div class='col-12 mt-3'>

						<label for='comment' class="input-title">Observações</label>

						<textarea
							class="clear-textarea input-lg-height"
							name='comment'
							id='comment'
							value="" required></textarea>
					</div>

					<div class='col-12 mt-3'>
						<button
							class="red-btn "
							type='submit'>
							Enviar
						</button>
					</div>
				</div>
			</div>
		</form>
	</section>
</div>

<script>
	document.addEventListener('DOMContentLoaded', function() {

		document.querySelectorAll('a[data-target]').forEach(link => {
			link.addEventListener('click', function(event) {
				event.preventDefault();
				const targetId = this.getAttribute('data-target');
				const modal = document.getElementById(targetId);
				if (modal) {
					modal.classList.remove('d-none');
				}
			});
		});

		document.querySelectorAll('.modal-overlay').forEach(modal => {
			modal.addEventListener('click', function(event) {
				if (
					event.target.classList.contains('modal-close') || event.target === this
				) {
					modal.classList.add('d-none');
				}
			});
		});
	});

	
</script>