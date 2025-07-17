CREATE TABLE IF NOT EXISTS public."orders" (
    id uuid NOT NULL PRIMARY KEY DEFAULT gen_random_uuid(),
    user_id uuid REFERENCES users(id),
    product_id uuid NOT NULL REFERENCES products(id),
    quantity integer NOT NULL,
    order_time timestamp DEFAULT CURRENT_TIMESTAMP,
    name varchar(255) NOT NULL,
    address varchar(255) NOT NULL,
    city varchar(100) NOT NULL,
    zip varchar(20) NOT NULL,
    phone varchar(30) NOT NULL
);