
# HOPEFUND – ENTITY RELATIONSHIP DIAGRAM

```mermaid
erDiagram

    USERS {
        int user_id PK
        varchar username
        varchar email
        varchar password_hash
        enum role
        enum status
        timestamp created_at
    }

    CHARITIES {
        int charity_id PK
        varchar name
        varchar registration_no
        varchar contact_email
        int user_id FK
        boolean is_verified
    }

    CAMPAIGNS {
        int campaign_id PK
        int charity_id FK
        varchar title
        decimal target_amount
        decimal raised_amount
        date end_date
        enum status
        varchar image_path
    }

    CAMPAIGN_UPDATES {
        int update_id PK
        int campaign_id FK
        varchar title
        text update_content
        timestamp created_at
    }

    DONATIONS {
        int donation_id PK
        int user_id FK
        int campaign_id FK
        varchar donor_name
        decimal amount
        timestamp donated_at
    }

    CONTACT_MESSAGES {
        int message_id PK
        varchar name
        varchar email
        varchar subject
        text message
        timestamp sent_at
    }

    USERS o|--o{ CHARITIES : manages
    CHARITIES ||--o{ CAMPAIGNS : creates
    CAMPAIGNS ||--o{ CAMPAIGN_UPDATES : has
    USERS o|--o{ DONATIONS : makes
    CAMPAIGNS ||--o{ DONATIONS : receives
```
