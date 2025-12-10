<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\Loader;
use Bitrix\Main\UserTable;

class UserInfoComponent extends CBitrixComponent implements Controllerable
{
    public function onPrepareComponentParams($params)
    {
        global $USER;

        if (!$USER->IsAuthorized()) {
            ShowError("Пользователь не авторизован");
            return [];
        }

        $params["USER_ID"] = (int)$USER->GetID();
        return $params;
    }

    protected function getUserData($userId)
    {
        $user = UserTable::getList([
            "filter" => ["ID" => $userId],
            "select" => [
                "ID",
                "NAME",
                "LAST_NAME",
                "PERSONAL_BIRTHDAY",
                "EMAIL",
                "PERSONAL_PHONE"
            ]
        ])->fetch();

        if ($user && $user["PERSONAL_BIRTHDAY"]) {
            $birthday = new DateTime($user["PERSONAL_BIRTHDAY"]);
            $today = new DateTime();
            $user["AGE"] = $today->diff($birthday)->y;
        } else {
            $user["AGE"] = null;
        }

        return $user;
    }

    public function updateAction($fields)
    {
        global $USER;

        if (!$USER->IsAuthorized() || $USER->GetID() != $this->arParams["USER_ID"]) {
            throw new \Bitrix\Main\AccessDeniedException("Нет прав для изменения данных");
        }

        foreach (["NAME", "LAST_NAME", "PERSONAL_PHONE"] as $field) {
            if (empty($fields[$field])) {
                throw new \Exception("Поле {$field} обязательно");
            }
        }

        $user = new \CUser;
        if (!$user->Update($USER->GetID(), $fields)) {
            throw new \Exception($user->LAST_ERROR);
        }

        return ["success" => true];
    }

    public function executeComponent()
    {
        if (!Loader::includeModule("main")) {
            ShowError("Не найден модуль main");
            return;
        }

        $userId = (int)$this->arParams["USER_ID"];
        $user = $this->getUserData($userId);

        if (!$user) {
            ShowError("Пользователь не найден");
            return;
        }

        $this->arResult = [
            "USER"     => $user,
            "IS_OWNER" => true
        ];

        $this->includeComponentTemplate();
    }
}
