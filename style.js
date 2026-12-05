const form = document.getElementById('contactForm');

if (form) {
    form.addEventListener('submit', function (event) {
        const values = {};
        const keys = ['name', 'companyName', 'email', 'age', 'message'];

        for (const key of keys) {
            values[key] = document.getElementById(key).value.trim();
        }

        if (keys.some(key => values[key] === '')) {
            alert('\u5fc5\u9808\u9805\u76ee\u304c\u672a\u5165\u529b\u3067\u3059\u3002\u5165\u529b\u5185\u5bb9\u3092\u3054\u78ba\u8a8d\u304f\u3060\u3055\u3044\u3002');
            event.preventDefault();
            return;
        }

        const message = `\u4e0b\u8a18\u306e\u5185\u5bb9\u3092\u672c\u5f53\u306b\u9001\u4fe1\u3057\u307e\u3059\u304b\uff1f\n\n\u304a\u540d\u524d: ${values.name}\n\u4f1a\u793e\u540d: ${values.companyName}\n\u30e1\u30fc\u30eb\u30a2\u30c9\u30ec\u30b9: ${values.email}\n\u5e74\u9f62: ${values.age}\n\u304a\u554f\u3044\u5408\u308f\u305b\u5185\u5bb9: ${values.message}`;
        if (!confirm(message)) {
            event.preventDefault();
        }
    });
}

const colorButton = document.querySelector('#colorButton');
const footer = document.querySelector('footer');
const colors = ['blue', 'red', 'yellow', 'gray'];
let currentIndex = 0;

if (colorButton && footer) {
    colorButton.addEventListener('click', function () {
        footer.style.backgroundColor = colors[currentIndex];
        currentIndex = (currentIndex + 1) % colors.length;
    });
}
