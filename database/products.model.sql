CREATE TABLE IF NOT EXISTS public."products" (
    id uuid NOT NULL PRIMARY KEY DEFAULT gen_random_uuid(),
    name varchar(225) NOT NULL,
    type varchar(50) NOT NULL, -- 'energy' or 'augmentation'
    description text,
    price numeric(10,2) NOT NULL,
    stock integer NOT NULL DEFAULT 0,
    is_listed boolean NOT NULL DEFAULT true,
    image varchar(255)
);