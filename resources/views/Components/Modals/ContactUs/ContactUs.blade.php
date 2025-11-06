<div
  class="position-fixed modal-overlay d-none"
>
  <section
    class="position-relative px-5 py-4 modal-style"
  >

    <div class='row align-items-center'>

      <p class="col-11 m-0 modal-title">Fale Conosco</p>

      <div class='col-1 text-end'>
        <i
          class="icon-x-close modal-close"
        ></i>
      </div>
    </div>

    <form
      class='row align-items-start justify-content-center pt-4'
    >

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
                value=""
              />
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
                value=""
              />
            </div>
          </div>

          <div class='col-12 mt-3'>

            <label for='phone' class="input-title">Telefone</label>

            <div class='clear-input-container'>
              <!-- LIB DE TELEFONES MUNDIAIS -->
              <!-- <PhoneInput -->
              <input
                class="clear-input"
                type='text'
                id='phone'
                name='phone'
                value=""
              />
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
              value=""></textarea>
          </div>

          <div class='col-12 mt-3'>
            <button
              class="red-btn "
              type='submit'
            >
              Enviar
            </button>
          </div>
        </div>
      </div>
    </form>
  </section>
</div>