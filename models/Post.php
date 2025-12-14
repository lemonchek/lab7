<?php
class Post {
    public $title;
    public $content;
    public $created_at;

    public function __construct($title, $content, $created_at = null) {
        $this->title = $title;
        $this->content = $content;
        $this->created_at = $created_at ?? date('d.m.Y');
    }

    public static function getAll(): array {
        return [
            new Post("Перший пост", "### Вітаю!\nЦе **перший** пост у Markdown."),
            new Post("PHP MVC", "MVC допомагає *структурувати* код."),
            new Post("Composer", "Composer — менеджер залежностей."),
            new Post("GitHub", "GitHub — платформа для коду."),
            new Post("Пошук", "Тут реалізовано розширений пошук."),
            new Post("Markdown", "Markdown — легка мова розмітки.")
        ];
    }
}