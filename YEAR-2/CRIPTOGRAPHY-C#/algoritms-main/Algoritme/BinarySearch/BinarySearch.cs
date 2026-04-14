

namespace Algoritme.BinarySearch;

public class BinarySearch<T> where T : IComparable<T>
{
    private T[] _array;

    public BinarySearch(T[] array)
    {
        this._array = array;
    }

    public int CreateBinarySearch(T value)
    {
        Sort();
        int low = 0;
        int high = _array.Length - 1;

        while (low <= high)
        {
            int middle = low + ((high - low)/2);
            T guess = this._array[middle];

            if (guess.Equals(value))
            {
                return middle;
            }

            if (guess.CompareTo(value) < 0)
            {
                low = middle + 1;
            }
            else
            {
                high = middle - 1;
            }
        }

        return -1;
    }

    public void Sort()
    {
        Array.Sort(_array);
    }

}