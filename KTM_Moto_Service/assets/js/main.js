document.addEventListener('DOMContentLoaded', () => {
  // Event: konfirmimi para veprimeve që ndryshojnë të dhënat.
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', event => {
      if (!confirm(el.dataset.confirm || 'A jeni të sigurt?')) event.preventDefault();
    });
  });

  // Event: kërkimi në listën e shërbimeve pa rifreskuar faqen.
  const search = document.getElementById('serviceSearch');
  const table = document.getElementById('servicesTable');
  if (search && table) {
    search.addEventListener('input', () => {
      const term = search.value.toLocaleLowerCase('sq');
      table.querySelectorAll('tbody tr').forEach(row => {
        row.hidden = !row.innerText.toLocaleLowerCase('sq').includes(term);
      });
    });
  }

  // Event: numërimi i karaktereve në përshkrimin e shërbimit.
  const description = document.querySelector('textarea[name="description"]');
  const counter = document.getElementById('descriptionCount');
  if (description && counter) {
    const updateCount = () => counter.textContent = description.value.length;
    description.addEventListener('input', updateCount);
    updateCount();
  }

  // Event: reagimi kur ndryshon slajdi kryesor.
  const slider = document.getElementById('heroSlider');
  if (slider) {
    slider.addEventListener('slid.bs.carousel', event => {
      slider.dataset.currentSlide = event.to;
    });
  }

  // Kontroll bazë i formularit para dërgimit.
  document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    });
  });

  // Mbyllja automatike e njoftimeve.
  document.querySelectorAll('.auto-dismiss').forEach(el => {
    setTimeout(() => bootstrap.Alert.getOrCreateInstance(el).close(), 4500);
  });
});
