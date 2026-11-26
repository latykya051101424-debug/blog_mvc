<?php

class Post {
    public string $title;
    public string $content;
    public string $createdAt;

    public function __construct(string $title, string $content, string $createdAt = '26.11.2026') {
        $this->title = $title;
        $this->content = $content;
        $this->createdAt = $createdAt;
    }

    public static function getAll(): array {
        return [
            new Post("Мій перший пост", "Це приклад **першого поста** в блозі.", "22.11.2026"),
            new Post("MVC у PHP", "**MVC** — це розділення коду на *Model, View, Controller*.", "23.11.2026"),
            new Post("Composer", "`Composer` — менеджер залежностей для PHP.", "24.11.2026"),
            new Post("GitHub", "**GitHub** — сервіс для зберігання коду.", "25.11.2026"),
            new Post("Наступний крок", "Далі можна додати базу даних.", date('d.m.Y')),
        ];
    }

    public static function search(string $query): array {
        $posts = self::getAll();
        if ($query === '') {
            return $posts;
        }

        return array_filter($posts, function (Post $post) use ($query) {
            return mb_stripos($post->title, $query) !== false;
        });
    }
}