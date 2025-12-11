DROP TABLE IF EXISTS User_Feature_Access CASCADE;
DROP TABLE IF EXISTS Push_Preferences CASCADE;
DROP TABLE IF EXISTS Push_Subscriptions CASCADE;
DROP TABLE IF EXISTS Chat_Messages CASCADE;
DROP TABLE IF EXISTS Chat_Room CASCADE;
DROP TABLE IF EXISTS Auction_Bids CASCADE;
DROP TABLE IF EXISTS Auctions CASCADE;
DROP TABLE IF EXISTS Order_Items CASCADE;
DROP TABLE IF EXISTS Orders CASCADE;
DROP TABLE IF EXISTS Category_Item CASCADE;
DROP TABLE IF EXISTS Cart_Item CASCADE;
DROP TABLE IF EXISTS Product CASCADE;
DROP TABLE IF EXISTS Category CASCADE;
DROP TABLE IF EXISTS Store CASCADE;
DROP TABLE IF EXISTS "User" CASCADE;

-- Create enum types
CREATE TYPE user_role AS ENUM ('BUYER', 'SELLER', 'ADMIN');
CREATE TYPE order_status AS ENUM ('waiting_approval', 'approved', 'rejected', 'on_delivery', 'received');
CREATE TYPE auction_status AS ENUM ('scheduled', 'active', 'ended', 'cancelled');
CREATE TYPE message_type_enum AS ENUM ('text', 'image', 'item_preview');
CREATE TYPE feature_name_enum AS ENUM ('checkout_enabled', 'chat_enabled', 'auction_enabled');


-- Create User table
CREATE TABLE "User" (
    user_id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role user_role NOT NULL,
    address TEXT NOT NULL,
    balance INTEGER DEFAULT 0,
    user_logo_path VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create Store table
CREATE TABLE Store (
    store_id SERIAL PRIMARY KEY,
    user_id INTEGER UNIQUE NOT NULL,
    store_name VARCHAR(255) UNIQUE NOT NULL,
    store_description TEXT,
    store_logo_path VARCHAR(500),
    balance INTEGER DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES "User"(user_id) ON DELETE CASCADE
);

-- Create Category table
CREATE TABLE Category (
    category_id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE
);

-- Create Product table
CREATE TABLE Product (
    product_id SERIAL PRIMARY KEY,
    store_id INTEGER NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    description TEXT,
    price INTEGER NOT NULL CHECK (price > 0),
    stock INTEGER NOT NULL CHECK (stock >= 0),
    main_image_path VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP DEFAULT NULL,
    FOREIGN KEY (store_id) REFERENCES Store(store_id) ON DELETE CASCADE
);

-- Create Category_Item junction table
CREATE TABLE Category_Item (
    category_id INTEGER NOT NULL,
    product_id INTEGER NOT NULL,
    PRIMARY KEY (category_id, product_id),
    FOREIGN KEY (category_id) REFERENCES Category(category_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES Product(product_id) ON DELETE CASCADE
);

-- Create Cart_Item table
CREATE TABLE Cart_Item (
    cart_item_id SERIAL PRIMARY KEY,
    buyer_id INTEGER NOT NULL,
    product_id INTEGER NOT NULL,
    quantity INTEGER NOT NULL CHECK (quantity > 0),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_selected BOOLEAN DEFAULT TRUE NOT NULL,
    UNIQUE (buyer_id, product_id),
    FOREIGN KEY (buyer_id) REFERENCES "User"(user_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES Product(product_id) ON DELETE CASCADE
);

-- Create Orders table (renamed from Order to avoid SQL keyword conflict)
CREATE TABLE Orders (
    order_id SERIAL PRIMARY KEY,
    buyer_id INTEGER NOT NULL,
    store_id INTEGER NOT NULL,
    total_price INTEGER NOT NULL CHECK (total_price > 0),
    shipping_address TEXT NOT NULL,
    status order_status DEFAULT 'waiting_approval',
    reject_reason TEXT,
    confirmed_at TIMESTAMP,
    delivery_time TIMESTAMP,
    received_at TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (buyer_id) REFERENCES "User"(user_id) ON DELETE CASCADE,
    FOREIGN KEY (store_id) REFERENCES Store(store_id) ON DELETE CASCADE
);

-- Create Order_Items table
CREATE TABLE Order_Items (
    order_item_id SERIAL PRIMARY KEY,
    order_id INTEGER NOT NULL,
    product_id INTEGER NOT NULL,
    quantity INTEGER NOT NULL CHECK (quantity > 0),
    price_at_order INTEGER NOT NULL CHECK (price_at_order > 0),
    subtotal INTEGER NOT NULL CHECK (subtotal > 0),
    FOREIGN KEY (order_id) REFERENCES Orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES Product(product_id) ON DELETE CASCADE
);

-- Create Auctions table 
CREATE TABLE Auctions (
    auction_id SERIAL PRIMARY KEY,
    product_id INTEGER NOT NULL REFERENCES Product(product_id) ON DELETE CASCADE,
    starting_price INTEGER NOT NULL CHECK (starting_price > 0),
    current_price INTEGER NOT NULL CHECK (current_price >= starting_price),
    min_increment INTEGER NOT NULL CHECK (min_increment > 0),
    quantity INTEGER NOT NULL CHECK (quantity > 0),
    start_time TIMESTAMP NOT NULL,
    end_time TIMESTAMP NULL,
    status auction_status NOT NULL DEFAULT 'scheduled',
    winner_id INTEGER NULL REFERENCES "User"(user_id) ON DELETE SET NULL,
    created_at TIMESTAMP NOT NULL DEFAULT now()
);

-- Create Auctions_Bids table
CREATE TABLE Auction_Bids (
    bid_id SERIAL PRIMARY KEY,
    auction_id INTEGER NOT NULL REFERENCES Auctions(auction_id) ON DELETE CASCADE,
    bidder_id INTEGER NOT NULL REFERENCES "User"(user_id) ON DELETE CASCADE,
    bid_amount INTEGER NOT NULL CHECK (bid_amount > 0),
    bid_time TIMESTAMP NOT NULL DEFAULT now()
);

-- Create Chat_Room table
CREATE TABLE Chat_Room (
    store_id INTEGER NOT NULL REFERENCES Store(store_id) ON DELETE CASCADE,
    buyer_id INTEGER NOT NULL REFERENCES "User"(user_id) ON DELETE CASCADE,
    last_message_at TIMESTAMP NULL,
    created_at TIMESTAMP NOT NULL DEFAULT now(),
    updated_at TIMESTAMP NOT NULL DEFAULT now(),
    PRIMARY KEY (store_id, buyer_id)
);

-- Create Chat_Messages table
CREATE TABLE Chat_Messages (
    message_id SERIAL PRIMARY KEY,
    store_id INTEGER NOT NULL,
    buyer_id INTEGER NOT NULL,
    sender_id INTEGER NOT NULL REFERENCES "User"(user_id) ON DELETE CASCADE,
    message_type message_type_enum NOT NULL,
    content TEXT NOT NULL,
    product_id INTEGER NULL REFERENCES Product(product_id) ON DELETE SET NULL,
    is_read BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMP NOT NULL DEFAULT now(),
    FOREIGN KEY (store_id, buyer_id) REFERENCES Chat_Room(store_id, buyer_id) ON DELETE CASCADE
);

-- Create Push_Subscriptions table
CREATE TABLE Push_Subscriptions (
    subscription_id SERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL REFERENCES "User"(user_id) ON DELETE CASCADE,
    endpoint TEXT NOT NULL,
    p256dh_key TEXT NOT NULL,
    auth_key TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT now()
);

-- Create Push_Preferences table 
CREATE TABLE Push_Preferences (
    user_id INTEGER PRIMARY KEY REFERENCES "User"(user_id) ON DELETE CASCADE,
    chat_enabled BOOLEAN NOT NULL DEFAULT TRUE,
    auction_enabled BOOLEAN NOT NULL DEFAULT TRUE,
    order_enabled BOOLEAN NOT NULL DEFAULT TRUE,
    updated_at TIMESTAMP NOT NULL DEFAULT now()
);

-- Create User_Feature_Access table 
CREATE TABLE User_Feature_Access (
    access_id SERIAL PRIMARY KEY,
    user_id INTEGER NULL REFERENCES "User"(user_id) ON DELETE CASCADE,
    feature_name feature_name_enum NOT NULL,
    is_enabled BOOLEAN NOT NULL DEFAULT TRUE,
    reason TEXT NULL,
    updated_at TIMESTAMP NOT NULL DEFAULT now(),
    UNIQUE (user_id, feature_name)
);

-- For global flags (user_id IS NULL)
CREATE UNIQUE INDEX idx_global_flags ON User_Feature_Access (feature_name) WHERE user_id IS NULL;

-- Create indexes for better performance
CREATE INDEX idx_user_email ON "User"(email);
CREATE INDEX idx_user_role ON "User"(role);
CREATE INDEX idx_store_user ON Store(user_id);
CREATE INDEX idx_product_store ON Product(store_id);
CREATE INDEX idx_product_deleted ON Product(deleted_at);
CREATE INDEX idx_cart_buyer ON Cart_Item(buyer_id);
CREATE INDEX idx_cart_product ON Cart_Item(product_id);
CREATE INDEX idx_order_buyer ON Orders(buyer_id);
CREATE INDEX idx_order_store ON Orders(store_id);
CREATE INDEX idx_order_status ON Orders(status);
CREATE INDEX idx_order_items_order ON Order_Items(order_id);
CREATE INDEX idx_order_items_product ON Order_Items(product_id);
CREATE INDEX idx_auctions_product_id ON Auctions(product_id);
CREATE INDEX idx_bids_auction_id ON Auction_Bids(auction_id);

-- Create function to update updated_at timestamp
CREATE OR REPLACE FUNCTION update_updated_at_column()
RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at = CURRENT_TIMESTAMP;
    RETURN NEW;
END;
$$ language 'plpgsql';

-- Create triggers for updated_at
CREATE TRIGGER update_user_updated_at BEFORE UPDATE ON "User" FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_store_updated_at BEFORE UPDATE ON Store FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_product_updated_at BEFORE UPDATE ON Product FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_cart_item_updated_at BEFORE UPDATE ON Cart_Item FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER update_chat_room_updated_at BEFORE UPDATE ON Chat_Room FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER trg_push_preferences_updated_at BEFORE UPDATE ON Push_Preferences FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
CREATE TRIGGER trg_user_feature_access_updated_at BEFORE UPDATE ON User_Feature_Access FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

-- Create trigger to update current_price in Auctions on bid
CREATE OR REPLACE FUNCTION set_current_price()
RETURNS TRIGGER AS $$
BEGIN
    IF NEW.current_price IS NULL THEN
        NEW.current_price := NEW.starting_price;
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_set_current_price BEFORE INSERT ON Auctions FOR EACH ROW EXECUTE FUNCTION set_current_price();


-- Trigger function untuk update Chat_Room.last_message_at saat pesan baru
CREATE OR REPLACE FUNCTION update_chat_room_last_message()
RETURNS TRIGGER AS $$
BEGIN
    UPDATE Chat_Room
    SET last_message_at = NEW.created_at
    WHERE store_id = NEW.store_id AND buyer_id = NEW.buyer_id;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_update_chat_room_last_message AFTER INSERT ON Chat_Messages FOR EACH ROW EXECUTE FUNCTION update_chat_room_last_message();


