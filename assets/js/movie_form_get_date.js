document.addEventListener('turbo:load', () => {

  const dateField = document.querySelector('#event_form_event_date');

  function setDate() {
    dateField.valueAsDate = new Date()
  }

  setDate();
});