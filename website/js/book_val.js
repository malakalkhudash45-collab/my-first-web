// ملف booking_val.js
window.onload = function () {
    const reservationForm = document.getElementById('reservationForm');
    
    if (reservationForm) {
        // 1. إعداد القيود على تقويم التاريخ (Date Picker)
        let dateInput = document.getElementsByName('event_date')[0];
        let today = new Date();
        let todayStr = today.toISOString().split('T')[0];
        
        // حساب تاريخ بعد 5 سنوات من الآن
        let maxDate = new Date();
        maxDate.setFullYear(today.getFullYear() + 5);
        let maxDateStr = maxDate.toISOString().split('T')[0];

        if (dateInput) {
            dateInput.min = todayStr; // يمنع اختيار تاريخ قديم
            dateInput.max = maxDateStr; // يمنع اختيار تاريخ بعد 5 سنوات
        }

        reservationForm.onsubmit = function (e) {
            let eventDate = document.getElementsByName('event_date')[0].value;
            let eventTime = document.getElementsByName('event_time')[0].value;
            let guests = document.getElementsByName('guests')[0].value;

            // 2. التحقق من التاريخ (برمجياً)
            if (eventDate === "") {
                alert("يرجى اختيار تاريخ الحجز");
                e.preventDefault();
                return false;
            }

            let selectedDate = new Date(eventDate);
            if (selectedDate < today.setHours(0,0,0,0)) {
                alert("عذراً، لا يمكن اختيار تاريخ قديم");
                e.preventDefault();
                return false;
            }
            
            if (selectedDate > maxDate) {
                alert("عذراً، لا يمكن الحجز لتاريخ يتجاوز 5 سنوات من الآن");
                e.preventDefault();
                return false;
            }

            // 3. التحقق من الوقت (منع ما بعد الساعة 12 ليلاً)
            if (eventTime !== "") {
                let hour = parseInt(eventTime.split(':')[0]);
                // الساعات من 00 (منتصف الليل) حتى 06 صباحاً تعتبر "بعد 12" وغير مسموح بها
                if (hour >= 0 && hour < 6) {
                    alert("نعتذر، الحجوزات غير متاحة بعد الساعة 12 منتصف الليل وحتى 6 صباحاً");
                    e.preventDefault();
                    return false;
                }
            }

            // 4. التحقق من عدد الضيوف
            if (guests <= 0 || guests === "") {
                alert("يرجى إدخال عدد ضيوف صحيح (1 على الأقل)");
                e.preventDefault();
                return false;
            }
        };
    }
};