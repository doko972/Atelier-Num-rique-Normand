/**
 * Liens d'appel, de SMS et de WhatsApp reconstitués au clic.
 *
 * Le numéro n'est jamais écrit en clair dans la page : il est masqué dans
 * `data-contact-key` (chiffres inversés, encodés en base 64). On ne le
 * reconstitue qu'au moment où une personne clique, ce qui écarte les robots
 * qui se contentent de lire le code des pages.
 *
 * Sans JavaScript, le lien garde son adresse de repli : le formulaire de
 * contact.
 */

const decode = (key) => {
    try {
        return atob(key).split('').reverse().join('');
    } catch {
        return '';
    }
};

const buildUrl = (channel, number, body) => {
    switch (channel) {
        case 'tel':
            return `tel:${number}`;
        case 'sms':
            // « ?&body= » : seule forme comprise par iPhone et Android.
            return body ? `sms:${number}?&body=${encodeURIComponent(body)}` : `sms:${number}`;
        case 'whatsapp':
            return body ? `https://wa.me/${number}?text=${encodeURIComponent(body)}` : `https://wa.me/${number}`;
        default:
            return null;
    }
};

export function initContactLinks() {
    document.addEventListener('click', (event) => {
        const link = event.target.closest('[data-contact][data-contact-key]');

        if (!link) {
            return;
        }

        const number = decode(link.dataset.contactKey);
        const url = number ? buildUrl(link.dataset.contact, number, link.dataset.contactBody) : null;

        if (!url) {
            return; // Repli : le formulaire de contact.
        }

        event.preventDefault();

        if (link.hasAttribute('data-contact-new-window')) {
            window.open(url, '_blank', 'noopener');
        } else {
            window.location.href = url;
        }
    });

    // Révélation à la demande (mentions légales) : le numéro s'affiche
    // en clair seulement après un clic sur « Afficher le numéro ».
    document.querySelectorAll('[data-contact-reveal]').forEach((button) => {
        button.addEventListener('click', () => {
            const number = decode(button.dataset.contactReveal);

            if (!number) {
                return;
            }

            const display = number.replace(/(\d{2})(?=\d)/g, '$1 ');
            const output = document.createElement('a');
            output.href = `tel:${number}`;
            output.textContent = display;

            button.replaceWith(output);
            output.focus();
        });
    });
}
