package school.lab_04;

import org.springframework.boot.SpringApplication;
import org.springframework.boot.autoconfigure.SpringBootApplication;
import school.lab_04.service.FuzzyService;

import java.util.Scanner;

@SpringBootApplication
public class Lab04Application {

    public static void main(String[] args) {
        FuzzyService service = new FuzzyService();

        test(service, 10, 90, 1000);  // холод + высокая влажность → высокий дождь
        test(service, 30, 30, 1025);  // жарко + низкая влажность → дождя нет
        test(service, 22, 55, 1008);  // комфортная погода → средний дождь
        test(service, 27, 65, 1010);  // ваш пример → средний дождь
        test(service, 5, 40, 990);    // низкое давление → дождь
        test(service, 35, 80, 1015);  // жара + влажность высокая → гроза вероятна
        test(service, 15, 20, 1030);  // высокая давление → осадков почти нет
    }

    private static void test(FuzzyService service, double t, double h, double p) {
        double rainChance = service.predictRain(t, h, p);
        System.out.println("\n=== Test Case ===");
        System.out.println("Температура: " + t);
        System.out.println("Влажность: " + h);
        System.out.println("Давление: " + p);
        System.out.println("Вероятность осадков: " + rainChance + "%");
    }
}
