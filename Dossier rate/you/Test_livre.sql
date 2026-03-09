CREATE TABLE LIVRE ( 
    ISBN varchar (20) PRIMARY KEY,    
    titre varchar (20),   
     prix decimal (10,2));



ALTER TABLE LIVRE MODIFY prix float (5);

INSERT INTO LIVRE (ISBN, titre, prix) VALUES
('9781234567890', 'SQL Facile', 29.99),
('9789876543210', 'Python Base', 45.50),
('9781111111111', 'Java Expert', 60.00),
('9782222222222', 'C++ Guide', 38.75),
('9783333333333', 'Algo Débutant', 25.00);