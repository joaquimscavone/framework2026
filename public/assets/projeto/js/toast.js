
var toastElList = [].slice.call(document.querySelectorAll('.toast'))
var toastList = toastElList.map(function (toastEl) {
    t = new bootstrap.Toast(toastEl, {
        autohide: true,
        delay: 5000
    });
    t.show();
    return t;
});
