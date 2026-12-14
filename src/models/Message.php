<?php
class Message
{
    public static function create(array $data): int
    {
        return db_run('INSERT INTO contact_messages (user_id, sender_name, email, subject, message_text) VALUES (?, ?, ?, ?, ?)',
            'issss', [$data['user_id'], $data['name'], $data['email'], $data['subject'], $data['message']]);
    }
    public static function all(): array
    {
        return db_all('SELECT * FROM contact_messages ORDER BY date_sent DESC');
    }
    public static function newCount(): int
    {
        return (int) db_one("SELECT COUNT(*) AS n FROM contact_messages WHERE status = 'New'")['n'];
    }
    public static function markRead(int $id): void
    {
        db_run("UPDATE contact_messages SET status = 'Read' WHERE message_id = ?", 'i', [$id]);
    }
}
