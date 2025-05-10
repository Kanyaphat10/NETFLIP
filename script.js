input = document.querySelector('input');
listItems = document.querySelectorAll('td'); // ใช้ querySelectorAll เพื่อเลือกทุก td
input.addEventListener('input', filter);

function filter() {
    search = input.value.toLowerCase(); // ทำให้เป็นตัวพิมพ์เล็กเพื่อให้การค้นหาถูกต้อง

    listItems.forEach(function(td) {
        text = td.innerHTML.toLowerCase(); // ทำให้เป็นตัวพิมพ์เล็กเหมือนกัน
        found = text.indexOf(search); // ใช้ indexOf แทนการใช้ find เพื่อตรวจสอบการค้นหา

        if (search == '' || found != -1) {
            td.style.display = 'table-cell'; // แสดงผล
        } else {
            td.style.display = 'none'; // ซ่อนผล
        }
    });
}
