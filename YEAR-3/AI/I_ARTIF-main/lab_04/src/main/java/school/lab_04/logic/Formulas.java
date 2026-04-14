package school.lab_04.logic;

public class Formulas {


    public static double calculateLow(double x, int a, int b) {
        if (x <= a) return 1.0;
        else if (x < b) return (b - x) / (b - a);
        else return 0.0;
    }


    public static double calculateMid(double x, int a, int b, int c) {
        if (x <= a || x >= c) return 0.0;
        else if (x < b) return (x - a) / (b - a);
        else return (c - x) / (c - b);
    }


    public static double calculateHigh(double x, int a, int b) {
        if (x <= a) return 0.0;
        else if (x < b) return (x - a) / (b - a);
        else return 1.0;
    }
}
