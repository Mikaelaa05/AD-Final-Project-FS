CREATE TABLE IF NOT EXISTS public."orders" (
    id uuid NOT NULL PRIMARY KEY DEFAULT gen_random_uuid(),
    user_id uuid NOT NULL REFERENCES users(id),
    product_id uuid NOT NULL REFERENCES products(id),
    quantity integer NOT NULL,
    order_time timestamp DEFAULT CURRENT_TIMESTAMP
);