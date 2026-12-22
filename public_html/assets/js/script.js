/* Каталог, корзина и оформление заказа. */
let products = [];
const rub = (n) => new Intl.NumberFormat('ru-RU').format(n) + ' ₽';
const safe = (value) =>
    String(value ?? '').replace(
        /[&<>"']/g,
        (ch) =>
            ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;',
            })[ch],
    );
const cartKey = 'lesikkpc_cart_v1';
// Читаем корзину из памяти браузера.
function getCart() {
    try {
        const items = JSON.parse(localStorage.getItem(cartKey) || '[]');
        return Array.isArray(items)
            ? items.filter(
                  (item) =>
                      item &&
                      Number.isInteger(item.id) &&
                      item.id > 0 &&
                      Number.isInteger(item.quantity) &&
                      item.quantity > 0 &&
                      item.quantity <= 20,
              )
            : [];
    } catch {
        return [];
    }
}
// Сохраняем корзину и обновляем счетчик в шапке.
function saveCart(items) {
    try {
        localStorage.setItem(cartKey, JSON.stringify(items));
    } catch {
        toast('Браузер запрещает сохранять корзину.');
    }
    updateCount();
}
function updateCount() {
    const count = getCart().reduce(
        (sum, item) => sum + Number(item.quantity || 0),
        0,
    );
    document
        .querySelectorAll('.cart-count')
        .forEach((node) => (node.textContent = count));
}
function toast(message) {
    const el = document.querySelector('#toast');
    if (!el) return;
    el.textContent = message;
    el.classList.add('show');
    clearTimeout(window.toastTimer);
    window.toastTimer = setTimeout(() => el.classList.remove('show'), 2700);
}
function notice(message) {
    const el = document.querySelector('#notice');
    if (el) {
        el.hidden = false;
        el.textContent = message;
    }
}
function addItem(id) {
    const p = products.find((item) => Number(item.id) === Number(id));
    if (!p || Number(p.stock) < 1) return;
    const cart = getCart();
    const found = cart.find((item) => item.id === Number(id));
    const quantity = found ? found.quantity : 0;
    if (quantity >= Math.min(20, Number(p.stock))) {
        toast('Нельзя добавить больше товара, чем есть на складе.');
        return;
    }
    if (found) found.quantity++;
    else cart.push({ id: Number(id), quantity: 1 });
    saveCart(cart);
    toast('Товар добавлен в корзину');
}
// Создаем карточку товара из данных каталога.
function productCard(p) {
    const stock = Number(p.stock);
    return `<article class="product-card"><div class="product-photo"><img src="assets/img/${safe(p.image)}" alt="${safe(p.name)}" loading="lazy"></div><div class="product-info"><span class="product-category">${safe(p.category)}</span><h3>${safe(p.name)}</h3><p>${safe(p.description)}</p><span class="stock ${stock ? '' : 'no'}">${stock ? 'В наличии: ' + stock + ' шт.' : 'Нет в наличии'}</span><div class="product-bottom"><strong>${rub(Number(p.price))}</strong><button class="add-btn" type="button" data-add="${Number(p.id)}" aria-label="Добавить ${safe(p.name)} в корзину" ${stock ? '' : 'disabled'}>В корзину</button></div></div></article>`;
}
// Запрашиваем товары у PHP-контроллера.
async function loadProducts() {
    const response = await fetch('api.php?action=products', {
        cache: 'no-store',
    });
    if (!response.ok) throw Error('Не удалось загрузить каталог');
    const data = await response.json();
    if (!data.ok) throw Error('Не удалось загрузить каталог');
    return data.products;
}
function renderCatalog() {
    const root = document.querySelector('#products');
    if (!root) return;
    const shown =
        document.body.dataset.page === 'home' ? products.slice(0, 4) : products;
    const counter = document.querySelector('#counter');
    if (counter) counter.textContent = 'Найдено: ' + shown.length;
    root.innerHTML = shown.length
        ? shown.map(productCard).join('')
        : '<p class="empty">Ничего не найдено. Измените запрос или категорию.</p>';
}
// При изменении фильтров обновляем каталог без перезагрузки.
function enableCatalog() {
    const form = document.querySelector('#catalog-filters'),
        field = form.elements;
    const params = new URLSearchParams(location.search);
    field.q.value = (params.get('q') || '').slice(0, 100);
    for (const key of ['category', 'sort'])
        if ([...field[key].options].some((o) => o.value === params.get(key)))
            field[key].value = params.get(key);
    let request, timer;
    const update = () => {
        request?.abort();
        const noticeBlock = document.querySelector('#notice');
        noticeBlock.hidden = true;
        const args = {
            action: 'products',
            q: field.q.value.trim(),
            category: field.category.value,
            sort: field.sort.value,
        };
        document.querySelector('#products').setAttribute('aria-busy', 'true');
        request = window.jQuery
            .ajax({ url: 'api.php', data: args, dataType: 'json' })
            .done((data) => {
                if (!data.ok) {
                    notice(data.error || 'Ошибка загрузки');
                    return;
                }
                products = data.products;
                renderCatalog();
            })
            .fail((_, status) => {
                if (status !== 'abort')
                    notice('Не удалось загрузить каталог. Попробуйте ещё раз.');
            })
            .always(() =>
                document
                    .querySelector('#products')
                    .setAttribute('aria-busy', 'false'),
            );
    };
    const schedule = () => {
        clearTimeout(timer);
        request?.abort();
        timer = setTimeout(update, 160);
    };
    field.q.addEventListener('input', schedule);
    for (const key of ['category', 'sort'])
        field[key].addEventListener('change', () => {
            clearTimeout(timer);
            update();
        });
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        clearTimeout(timer);
        update();
    });
    form.addEventListener('reset', () => {
        clearTimeout(timer);
        setTimeout(update, 0);
    });
    update();
}
function updateCartQty(id, diff) {
    const items = getCart();
    const i = items.findIndex((item) => item.id === id);
    if (i < 0) return;
    const p = products.find((item) => Number(item.id) === id);
    items[i].quantity = Math.max(
        0,
        Math.min(p ? Number(p.stock) : 20, 20, items[i].quantity + diff),
    );
    if (!items[i].quantity) items.splice(i, 1);
    saveCart(items);
    renderCart();
}
// Выводим товары в корзине и считаем итоговую сумму.
function renderCart() {
    const root = document.querySelector('#cart-list');
    if (!root) return;
    const items = getCart()
        .filter((item) =>
            products.some(
                (p) => Number(p.id) === item.id && Number(p.stock) > 0,
            ),
        )
        .map((item) => ({
            ...item,
            quantity: Math.min(
                item.quantity,
                20,
                Number(products.find((p) => Number(p.id) === item.id).stock),
            ),
        }));
    saveCart(items);
    let total = 0;
    root.innerHTML = items
        .map((item) => {
            const p = products.find((p) => Number(p.id) === item.id);
            if (!p) return '';
            const qty = Number(item.quantity);
            total += Number(p.price) * qty;
            return `<article class="cart-item"><img src="assets/img/${safe(p.image)}" alt="${safe(p.name)}"><div class="cart-item-details"><h3>${safe(p.name)}</h3><p>${rub(Number(p.price))} за шт.</p><div class="quantity-controls"><button data-qty="-1" data-id="${item.id}" aria-label="Уменьшить количество">−</button><b>${qty}</b><button data-qty="1" data-id="${item.id}" aria-label="Увеличить количество">+</button></div></div><div class="cart-item-price"><strong>${rub(Number(p.price) * qty)}</strong><button class="remove-item" data-remove="${item.id}">Удалить</button></div></article>`;
        })
        .join('');
    if (!root.innerHTML)
        root.innerHTML =
            '<p class="empty">Корзина пуста. <a class="all-link" href="catalog.php">Перейти к товарам</a></p>';
    document.querySelector('#total').textContent = rub(total);
    const button = document.querySelector('#order-button');
    if (button) button.disabled = !items.length;
}
// Отправляем заказ на сервер и проверяем ответ.
async function submitOrder(form) {
    const cart = getCart();
    if (!cart.length) {
        toast('Добавьте товары в корзину');
        return;
    }
    const button = document.querySelector('#order-button');
    button.disabled = true;
    button.textContent = 'Отправляем...';
    const fields = new FormData(form);
    const input = {
        name: fields.get('name'),
        phone: fields.get('phone'),
        email: fields.get('email'),
        address: fields.get('address'),
        items: cart,
    };
    try {
        const res = await fetch('api.php?action=order', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': document.querySelector('meta[name=csrf-token]')
                    .content,
            },
            body: JSON.stringify(input),
        });
        const data = await res.json();
        if (!res.ok || !data.ok)
            throw Error(data.error || 'Не удалось оформить заказ');
        saveCart([]);
        document.querySelector('#cart-list').innerHTML =
            '<p class="empty">Корзина пуста.</p>';
        document.querySelector('#total').textContent = '0 ₽';
        form.hidden = true;
        const box = document.querySelector('#order-success');
        box.hidden = false;
        box.textContent = `Спасибо! Ваш заказ №${data.order_id} на сумму ${rub(Number(data.total))} сохранён.`;
    } catch (error) {
        notice(error.message);
        button.disabled = false;
        button.textContent = 'Оформить заказ';
    }
}
// Подключаем обработчики событий при загрузке страницы.
async function main() {
    updateCount();
    document.addEventListener('click', (event) => {
        const add = event.target.closest('[data-add]');
        if (add) addItem(Number(add.dataset.add));
        const qty = event.target.closest('[data-qty]');
        if (qty) updateCartQty(Number(qty.dataset.id), Number(qty.dataset.qty));
        const remove = event.target.closest('[data-remove]');
        if (remove) {
            saveCart(
                getCart().filter(
                    (item) => item.id !== Number(remove.dataset.remove),
                ),
            );
            renderCart();
        }
    });
    const page = document.body.dataset.page;
    if (page === 'catalog' && window.jQuery) {
        enableCatalog();
        return;
    }
    if (!['home', 'catalog', 'cart'].includes(page)) return;
    try {
        products = await loadProducts();
        renderCatalog();
        if (page === 'cart') renderCart();
    } catch (error) {
        notice('Не удалось загрузить товары. Попробуйте позже.');
        const p = document.querySelector('#products');
        if (p) p.innerHTML = '';
        const list = document.querySelector('#cart-list');
        if (list) list.textContent = 'Корзина временно недоступна.';
    }
    document
        .querySelector('#order-form')
        ?.addEventListener('submit', (event) => {
            event.preventDefault();
            submitOrder(event.target);
        });
}
document.addEventListener('DOMContentLoaded', main);
