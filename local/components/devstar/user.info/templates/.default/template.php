<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$user = $arResult["USER"];
$owner = $arResult["IS_OWNER"];
?>

<div class="user-info">
    <h2>Информация о пользователе</h2>

    <ul id="user-view">
        <li><strong>Имя:</strong> <span id="view-NAME"><?=htmlspecialcharsbx($user["NAME"])?></span></li>
        <li><strong>Фамилия:</strong> <span id="view-LAST_NAME"><?=htmlspecialcharsbx($user["LAST_NAME"])?></span></li>
        <li><strong>Возраст:</strong> <?= ($user["AGE"] ? $user["AGE"] : "—") ?></li>
        <li><strong>Email:</strong> <?=htmlspecialcharsbx($user["EMAIL"])?></li>
        <li><strong>Телефон:</strong> <span id="view-PERSONAL_PHONE"><?=htmlspecialcharsbx($user["PERSONAL_PHONE"])?></span></li>
    </ul>

    <?php if ($owner): ?>
        <button id="edit-btn">Редактировать</button>

        <div id="edit-block" style="display:none; margin-top:20px;">
            <div class="form-row">
                <label>Имя *</label>
                <input type="text" id="edit-NAME" value="<?=htmlspecialcharsbx($user["NAME"])?>" required>
            </div>

            <div class="form-row">
                <label>Фамилия *</label>
                <input type="text" id="edit-LAST_NAME" value="<?=htmlspecialcharsbx($user["LAST_NAME"])?>" required>
            </div>

            <div class="form-row">
                <label>Телефон *</label>
                <input type="text" id="edit-PERSONAL_PHONE" value="<?=htmlspecialcharsbx($user["PERSONAL_PHONE"])?>" required>
            </div>

            <button id="save-btn">Сохранить</button>
            <button id="cancel-btn">Отмена</button>

            <div id="result" style="margin-top:10px;"></div>
        </div>

        <script>
            BX.ready(function(){
                const editBtn = BX("edit-btn");
                const editBlock = BX("edit-block");
                const saveBtn = BX("save-btn");
                const cancelBtn = BX("cancel-btn");

                const viewName = BX("view-NAME");
                const viewLastName = BX("view-LAST_NAME");
                const viewPhone = BX("view-PERSONAL_PHONE");

                const editName = BX("edit-NAME");
                const editLastName = BX("edit-LAST_NAME");
                const editPhone = BX("edit-PERSONAL_PHONE");

                editBtn.onclick = function(){
                    editBlock.style.display = "block";
                    editBtn.style.display = "none";
                };

                cancelBtn.onclick = function(){
                    editBlock.style.display = "none";
                    editBtn.style.display = "block";
                };

                saveBtn.onclick = function(){

                    BX.ajax.runComponentAction("devstar:user.info", "update", {
                        mode: "class",
                        data: {
                            fields: {
                                NAME: editName.value,
                                LAST_NAME: editLastName.value,
                                PERSONAL_PHONE: editPhone.value
                            }
                        }
                    }).then(function(response){

                        // обновляем отображение
                        viewName.innerHTML = editName.value;
                        viewLastName.innerHTML = editLastName.value;
                        viewPhone.innerHTML = editPhone.value;

                        BX("result").innerHTML = "Сохранено!";
                        editBlock.style.display = "none";
                        editBtn.style.display = "block";

                    }, function(error){
                        BX("result").innerHTML = "Ошибка: " + error.errors[0].message;
                    });
                };
            });
        </script>
    <?php endif; ?>
</div>
