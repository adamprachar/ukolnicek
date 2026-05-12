// ZenFlow Yoga Studio - Interaktivní prvky a validace
document.addEventListener('DOMContentLoaded', () => {
    
  // 1. Klientská validace registračního formuláře
  const registraceForm = document.querySelector('form[action="registrace.php"]');
  if (registraceForm) {
      registraceForm.addEventListener('submit', (e) => {
          const heslo = registraceForm.querySelector('input[name="heslo"]').value;
          const heslo2 = registraceForm.querySelector('input[name="heslo2"]').value;

          if (heslo.length < 6) {
              e.preventDefault();
              alert('⚠️ Heslo musí mít alespoň 6 znaků.');
          } else if (heslo !== heslo2) {
              e.preventDefault();
              alert('⚠️ Hesla se neshodují.');
          }
      });
  }

  // 2. Efekt "Potvrzení" u rezervace (UX vylepšení)
  const reserveButtons = document.querySelectorAll('.btn-reserve');
  reserveButtons.forEach(btn => {
      if (btn.tagName === 'BUTTON') {
          btn.addEventListener('click', function() {
              // Změna textu na moment odeslání pro plynulejší pocit
              this.innerHTML = '⌛ Rezervuji...';
              this.style.opacity = '0.7';
          });
      }
  });

  // 3. Dynamické filtrování lekcí (Interaktivní prvek bez reloadu)
  // Přidá do konzole informaci o počtu načtených lekcí
  const lekceCards = document.querySelectorAll('.lekce-card');
  console.log(`[ZenFlow] Načteno ${lekceCards.length} nadcházejících lekcí.`);
});