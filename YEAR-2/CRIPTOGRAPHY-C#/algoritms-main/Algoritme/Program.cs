using Algoritme.BinarySearch;

namespace Algoritme;

public class Program
{
    public static void Main(string[] args)
    {
        Console.WriteLine("_______Binary searching algorithm \n");
        /*
         * variables for binary searching  
         */
        int[] numsArray = { 10, 14, 55, 22, -12, 0, 312, 333, 981, 90 };
        string[] words = ["apple", "mom", "dad"];
        
        BinarySearch<int> binarySearchWithInts = new BinarySearch<int>(numsArray);
        binarySearchWithInts.Sort();
        BinarySearch<string> binarySearchWithStrings = new BinarySearch<string>(words);
        binarySearchWithStrings.Sort();
        int indexForInt = binarySearchWithInts.CreateBinarySearch(10);
        int indexForString = binarySearchWithStrings.CreateBinarySearch("dad");
        Console.WriteLine("Int index: " + indexForInt);
        Console.WriteLine("String index: " + indexForString);
        Console.WriteLine("________ENd of algorithm \n");
    }
}