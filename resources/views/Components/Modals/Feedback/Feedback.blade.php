<div
  class="position-fixed modal-overlay d-none"
>
  <section
    class="position-relative px-5 py-4 modal-style"
  >

    <div class="row align-items-center">
      <p class="col-11 m-0 modal-title">Enviar Feedback</p>

      <div class="col-1 text-end">
        <i
          class="icon-x-close modal-close"
        ></i>
      </div>
    </div>

    <form
      class="row align-items-start justify-content-center pt-4"
    >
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
                value=""
              />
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
                value=""
              />
            </div>
          </div>

          <div class="col-12 mt-3">
            <label for="nota" class="input-title">
              Nota
            </label>

            <div class="clear-input-container">
              <Stars />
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
              name="message"
              id="message"
              value=""
            ></textarea>
          </div>

          <div class="col-12 mt-3">
            <button
              class="red-btn "
              type="button">
              Enviar
            </button>
          </div>
        </div>
      </div>
    </form>
  </section>
</div>