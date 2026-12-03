document.addEventListener('DOMContentLoaded', () => {
    for (const form of document.forms) {
        const fields = Array.from(form.elements).filter((field) => field.willValidate);
        if (!fields.length) continue;

        form.noValidate = true;
        form.addEventListener('submit', (event) => {
            for (const field of fields) field.setCustomValidity('');

            const firstInvalid = fields.find((field) => {
                if (!field.willValidate) return false;
                const message = validationMessage(field);
                field.setCustomValidity(message);
                return Boolean(message);
            });

            if (firstInvalid) {
                event.preventDefault();
                firstInvalid.reportValidity();
            }
        });

        const clearErrors = () => {
            for (const field of fields) field.setCustomValidity('');
        };

        for (const field of fields) {
            field.addEventListener('input', clearErrors);
            field.addEventListener('change', clearErrors);
        }
    }
});

function validationMessage(field) {
    const { validity, dataset } = field;
    const value = field.type === 'password' ? field.value : field.value.trim();
    const length = Array.from(value).length;

    if (validity.badInput) return 'Введите число.';
    if (validity.valueMissing || (field.required && !value)) return 'Заполните это поле.';
    if (validity.typeMismatch) return 'Введите корректный email.';
    if (value && length < field.minLength) return 'Минимальная длина — ' + field.minLength + ' симв.';
    if (field.maxLength >= 0 && length > field.maxLength) return 'Максимальная длина — ' + field.maxLength + ' симв.';
    if (validity.rangeUnderflow) return 'Введите число не меньше ' + field.min + '.';
    if (validity.rangeOverflow) return 'Введите число не больше ' + field.max + '.';
    if (validity.stepMismatch) return 'Проверьте точность числа.';

    if (value && dataset.format === 'name' && !/^[\p{L}\s-]+$/u.test(value)) {
        return 'Введите только буквы, пробелы и дефисы.';
    }
    if (value && dataset.format === 'phone' && !/^\+?[0-9\s()-]{10,20}$/.test(value)) {
        return 'Введите корректный номер телефона.';
    }
    if (value && dataset.format === 'delivery-phone' && !/^[0-9+()\s-]+$/.test(value)) {
        return 'Введите корректный номер телефона.';
    }
    if (value && dataset.format === 'code' && !/^[A-Za-z0-9_-]+$/.test(value)) {
        return 'Используйте латинские буквы, цифры, дефис или подчёркивание.';
    }

    if (value && dataset.format === 'password') {
        if (!/\p{Lu}/u.test(value) || !/\p{Ll}/u.test(value)) {
            return 'Добавьте в пароль заглавную и строчную буквы.';
        }
        if (!/\p{N}/u.test(value)) return 'Добавьте в пароль хотя бы одну цифру.';
        if (!/[\p{Z}\p{S}\p{P}]/u.test(value)) return 'Добавьте в пароль хотя бы один спецсимвол.';
    }
    if (dataset.matches && value !== field.form.elements.namedItem(dataset.matches).value) {
        return 'Пароли не совпадают.';
    }

    if (field.type === 'file') {
        const file = field.files[0];
        if (file && !/\.(jpe?g|png|webp)$/i.test(file.name)) {
            return 'Выберите изображение в формате JPG, PNG или WebP.';
        }
        if (file && file.size > 5 * 1024 * 1024) return 'Максимальный размер файла — 5 МБ.';
    }

    return validity.valid ? '' : 'Проверьте значение этого поля.';
}
