// ملف customer_val.js
const customerForm = document.getElementById('customerForm');
if (customerForm) {
    customerForm.onsubmit = function (e) {
        let name = document.getElementsByName('cname')[0].value.trim();
        let phone = document.getElementsByName('phone')[0].value.trim();

        if (name.length < 3) {
            alert("يرجى إدخال الاسم الكامل (3 أحرف على الأقل)");
            e.preventDefault();
            return false;
        }
        if (phone.length < 9) {
            alert("يرجى إدخال رقم هاتف صحيح");
            e.preventDefault();
            return false;
        }
    };
}