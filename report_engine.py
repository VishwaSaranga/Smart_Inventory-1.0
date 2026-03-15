import mysql.connector
from mysql.connector import Error

def generate_report():
    try:
        connection = mysql.connector.connect(
            host='127.0.0.1',
            database='smart_inventory',
            user='root',
            password=''
        )
        
        if connection.is_connected():
            cursor = connection.cursor(dictionary=True)

            cursor.execute("SELECT name, stock_level, price FROM products")
            products = cursor.fetchall()
            
            total_value = 0
            
            width = 80 
            print("=" * width)
            print(f"{'MONTHLY INVENTORY REPORT':^80}")
            print("=" * width)
            
            print(f"{'Product Name':<30} | {'Stock':<8} | {'Unit Price':<15} | {'Total Value':<15}")
            print("-" * width)
            
            for product in products:
                u_price = float(product['price'])
                item_value = product['stock_level'] * u_price
                total_value += item_value
                
                print(f"{product['name']:<30} | {product['stock_level']:<8} | {u_price:>15,.2f} | {item_value:>15,.2f}")
                
            print("-" * width)
            print(f"TOTAL INVENTORY VALUE: LKR {total_value:,.2f}")
            print("=" * width)
            
    except Error as e:
        print(f"Error while connecting to MySQL: {e}")
    finally:
        if 'connection' in locals() and connection.is_connected():
            cursor.close()
            connection.close()
            print("Database connection closed.")

if __name__ == "__main__":
    generate_report()